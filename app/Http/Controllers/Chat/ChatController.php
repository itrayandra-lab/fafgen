<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Ecommerce\Product;
use App\Models\Ecommerce\Cart;
use App\Models\Ecommerce\OrderItem;
use App\Models\User\Address;
use App\Services\AiChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    private AiChatService $ai;

    public function __construct(AiChatService $ai)
    {
        $this->ai = $ai;
    }

    /**
     * GET /chat/history — load conversation history (last 24h)
     */
    public function history(Request $request)
    {
        $sessionId = $request->session()->get('chat_session_id');

        $conversation = ChatConversation::where('session_id', $sessionId)
            ->where('status', 'active')
            ->where('updated_at', '>=', now()->subHours(24))
            ->with(['messages' => fn($q) => $q->orderBy('created_at')])
            ->first();

        if (!$conversation) {
            return response()->json([
                'conversation_id' => null,
                'messages' => [],
            ]);
        }

        return response()->json([
            'conversation_id' => $conversation->id,
            'messages' => $conversation->messages->map(fn($m) => [
                'id'              => $m->id,
                'role'            => $m->role,
                'content'         => $m->content,
                'intent'          => $m->intent,
                'products'        => $m->choices['products'] ?? [],
                'links'           => $m->choices['links'] ?? [],
                'choices'         => null,
                'has_custom_input'=> $m->has_custom_input,
            ]),
        ]);
    }

    /**
     * POST /chat/send — send message and get AI reply
     */
    public function send(Request $request)
    {
        $request->validate([
            'message'         => 'required|string|max:300',
            'conversation_id' => 'nullable|integer|exists:chat_conversations,id',
        ]);

        $message = trim($request->input('message'));
        if (strlen($message) < 2) {
            return response()->json(['error' => __('messages.chat_message_too_short')], 422);
        }

        // Batas pemakaian harian (per pengunjung dan global) agar biaya token terkendali
        $day = now()->format('Ymd');
        $visitorKey = "raybot:{$day}:" . $request->ip();
        Cache::add($visitorKey, 0, now()->endOfDay());
        Cache::add("raybot:{$day}:all", 0, now()->endOfDay());
        if (Cache::increment($visitorKey) > (int) config('services.ai.per_day', 120)
            || Cache::increment("raybot:{$day}:all") > (int) config('services.ai.global_daily', 2500)) {
            return response()->json(['error' => 'Batas chat hari ini sudah tercapai. Coba lagi besok atau hubungi tim kami lewat halaman Kontak ya.'], 429);
        }

        // Get or create session ID
        $sessionId = $request->session()->get('chat_session_id');
        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
            $request->session()->put('chat_session_id', $sessionId);
        }

        // Get or create conversation
        $conversation = $this->getOrCreateConversation($request, $sessionId);

        // Save user message
        $userMsg = ChatMessage::create([
            'conversation_id' => $conversation->id,
            'role'            => 'user',
            'content'         => $message,
            'intent'          => $this->detectIntent($message),
            'created_at'      => now(),
        ]);

        // Build history for AI (last 6 messages, dipotong agar hemat token)
        $history = ChatMessage::where('conversation_id', $conversation->id)
            ->where('id', '!=', $userMsg->id)
            ->orderByDesc('id')
            ->take(6)
            ->get()
            ->reverse()
            ->values()
            ->map(fn($m) => ['role' => $m->role, 'content' => Str::limit($m->content, 300, '...')])
            ->toArray();

        // Fetch all active products from DB with descriptions
        $dbProducts = Product::published()
            ->select('id', 'name', 'slug', 'price', 'discount_price', 'image', 'category_id', 'description')
            ->with('category:id,name,slug')
            ->get()
            ->map(fn($p) => [
                'slug'     => $p->slug,
                'name'     => $p->name,
                'price'    => (int) ($p->discount_price ?? $p->price),
                'original_price' => (int) $p->price,
                'has_discount' => $p->discount_price !== null,
                'discount_percent' => $p->discount_price ? round((($p->price - $p->discount_price) / $p->price) * 100) : 0,
                'image'    => $p->image_url,
                'category' => $p->category->name ?? null,
                'description' => $p->description ?? '',
            ])
            ->toArray();

        // Build promo info from products with discount
        $promos = array_filter($dbProducts, fn($p) => $p['has_discount']);
        $promoText = '';
        if (!empty($promos)) {
            $promoText = "PROMO AKTIF: ";
            foreach (array_slice($promos, 0, 5) as $p) {
                $promoText .= "- {$p['name']} promo {$p['discount_percent']}% (Rp" . number_format($p['original_price']) . " → Rp" . number_format($p['price']) . "); ";
            }
        }

        // Build user context for personalized recommendations
        $userContext = $this->buildUserContext($request);

        // Add promo info to context
        if ($promoText) {
            $userContext['promo'] = $promoText;
        }

        // Call AI with products and user context
        try {
            $aiResult = $this->ai->chat($history, $message, $dbProducts, $userContext);
        } catch (\Throwable $e) {
            Log::error('ChatController: AI exception', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);
            $aiResult = [
                'answer'          => 'Maaf, aku lagi ada kendala teknis. Coba tanya lagi sebentar lagi atau lihat produk kami di halaman Koleksi ya!',
                'intent'          => 'other',
                'products'        => [],
                'choices'         => null,
                'has_custom_input'=> false,
            ];
        }

        // Resolve product slugs from AI response back to real DB products
        $resolvedProducts = [];
        if (!empty($aiResult['products'])) {
            $slugs = array_column($aiResult['products'], 'slug');
            $dbMatches = Product::published()
                ->whereIn('slug', $slugs)
                ->select('id', 'name', 'slug', 'price', 'discount_price', 'image')
                ->get();

            foreach ($aiResult['products'] as $ap) {
                $found = $dbMatches->firstWhere('slug', $ap['slug']);
                if ($found) {
                    $resolvedProducts[] = [
                        'slug'  => $found->slug,
                        'name'  => $found->name,
                        'price' => (int) ($found->discount_price ?? $found->price),
                        'image' => $found->image_url,
                    ];
                }
            }
        }

        $aiResult['intent'] = $userMsg->intent;

        // Save assistant message
        $assistantMsg = ChatMessage::create([
            'conversation_id' => $conversation->id,
            'role'            => 'assistant',
            'content'         => $aiResult['answer'],
            'intent'          => $aiResult['intent'],
            'choices'         => ['products' => $resolvedProducts, 'links' => $aiResult['links'] ?? []],
            'has_custom_input'=> $aiResult['has_custom_input'],
            'created_at'      => now(),
        ]);

        return response()->json([
            'conversation_id'  => $conversation->id,
            'user_message'     => [
                'id'      => $userMsg->id,
                'role'    => 'user',
                'content' => $message,
            ],
            'assistant_message'=> [
                'id'              => $assistantMsg->id,
                'role'            => 'assistant',
                'content'         => $aiResult['answer'],
                'intent'          => $aiResult['intent'],
                'products'        => $resolvedProducts,
                'links'           => $aiResult['links'] ?? [],
                'choices'         => null,
                'has_custom_input'=> $aiResult['has_custom_input'],
            ],
        ]);
    }

    /**
     * POST /chat/reset — reset conversation
     */
    public function reset(Request $request)
    {
        $sessionId = $request->session()->get('chat_session_id');

        if ($sessionId) {
            ChatConversation::where('session_id', $sessionId)
                ->where('status', 'active')
                ->update(['status' => 'closed']);
            $request->session()->forget('chat_session_id');
        }

        return response()->json(['success' => true]);
    }

    // ─── Private helpers ─────────────────────────────────────────────

    /**
     * Build user context for personalized AI recommendations
     */
    private function buildUserContext(Request $request): array
    {
        $ctx = [];

        // User profile
        $user = auth()->user();
        if ($user) {
            $parts = [];
            if (!empty($user->name)) $parts[] = "Nama: {$user->name}";
            if ($user->gender === 'L') $parts[] = "Pria";
            elseif ($user->gender === 'P') $parts[] = "Wanita";
            if (!empty($user->age)) $parts[] = "Umur: {$user->age}";
            if (!empty($parts)) $ctx['user'] = implode(', ', $parts);
        }

        // Cart items (only for logged in users)
        $cartItems = [];
        if ($user) {
            $cart = Cart::where('user_id', $user->id)->with('items.product:id,name')->first();
            if ($cart) {
                $cartItems = $cart->items->pluck('product.name')->filter()->toArray();
            }
        }
        if (!empty($cartItems)) {
            $ctx['cart'] = 'Di cart: ' . implode(', ', $cartItems);
        }

        // Order history (just product names)
        if ($user) {
            $orders = OrderItem::whereHas('order', fn($q) => $q->where('user_id', $user->id)->whereIn('status', ['paid', 'completed']))
                ->with('product:id,name')
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get()
                ->pluck('product.name')
                ->filter()
                ->toArray();
            if (!empty($orders)) {
                $ctx['history'] = 'Pernah beli: ' . implode(', ', $orders);
            }
        }

        return !empty($ctx) ? $ctx : ['user' => 'Tamu'];
    }

    private function getOrCreateConversation(Request $request, string $sessionId): ChatConversation
    {
        $existing = ChatConversation::where('session_id', $sessionId)
            ->where('status', 'active')
            ->where('updated_at', '>=', now()->subHours(24))
            ->first();

        if ($existing) {
            return $existing;
        }

        ChatConversation::where('session_id', $sessionId)
            ->where('status', 'active')
            ->update(['status' => 'closed']);

        return ChatConversation::create([
            'user_id'    => auth()->check() ? auth()->id() : null,
            'session_id' => $sessionId,
            'status'     => 'active',
        ]);
    }

    private function detectIntent(string $text): string
    {
        $t = strtolower($text);

        $patterns = [
            'greeting'  => ['halo', 'hai', 'hi', 'hello', 'pagi', 'siang', 'malam', 'apa kabar'],
            'skincare'  => ['jerawat', 'kulit', 'wajah', 'acne', 'kering', 'berminyak', 'kusam', 'serum', 'moisturizer', 'sunscreen', 'cleanser', 'cream', 'produk'],
            'wellness'  => ['suplemen', 'vitamin', 'collagen', 'kolagen', 'wellness', 'kesehatan'],
            'affiliate' => ['affiliate', 'afiliasi', 'komisi', 'daftar', 'join', 'referral'],
            'pricing'   => ['harga', 'promo', 'diskon', 'murah', 'sale', 'beli', 'berapa'],
            'shipping'  => ['ongkir', 'kirim', 'pengiriman', 'order', 'pemesanan'],
            'payment'   => ['bayar', 'payment', 'transfer', 'dana', 'ovo', 'gopay'],
        ];

        foreach ($patterns as $intent => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($t, $keyword)) {
                    return $intent;
                }
            }
        }

        return 'other';
    }
}
