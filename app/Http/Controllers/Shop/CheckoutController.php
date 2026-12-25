<?php

namespace App\Http\Controllers\Shop;

use App\Models\Ecommerce\Cart;
use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\OrderItem;
use App\Models\Ecommerce\Product;
use App\Models\Ecommerce\Voucher;
use App\Models\Ecommerce\VoucherUsage;
use App\Models\ShippingMethod;
use App\Services\RajaOngkirService;
use App\Services\Shipping\ShippingException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends \App\Http\Controllers\Controller
{
    /**
     * Step 1: Alamat & Ongkir
     */
    public function index()
    {
        $cartItems = $this->getCartItems();

        if (empty($cartItems)) {
            return redirect()->route('cart.index')
                ->with('error', __('messages.checkout_cart_empty'));
        }

        $subtotal = array_sum(array_column($cartItems, 'subtotal'));
        $totalWeight = array_sum(array_map(fn($item) => ($item['product']->weight ?? 200) * $item['quantity'], $cartItems));

        // Ambil semua alamat tersimpan user
        $savedAddresses = auth()->user()->addresses()->orderBy('is_default', 'desc')->orderBy('created_at', 'desc')->get();

        // Alamat default
        $userAddress = $savedAddresses->where('is_default', true)->first();

        // Ambil data dari session jika ada (saat kembali dari payment page)
        $sessionShipping = session('checkout_shipping');

        // Opsi ambil sendiri di pabrik hanya untuk user yang sedang aktif di mode karyawan
        $user = auth()->user();
        $activeMode = app(\App\Services\ModeService::class)->effectiveMode($user);
        $showPickupOption = $activeMode === 'employee' && $user->isActiveEmployee();

        return view('checkout.shipping', array_merge(
            compact('cartItems', 'subtotal', 'totalWeight', 'userAddress', 'savedAddresses', 'sessionShipping', 'showPickupOption'),
            ['courierGroups' => ShippingMethod::activeCourierGroups()]
        ));
    }

    /**
     * Step 1 -> Step 2: Simpan data shipping ke session, lanjut ke payment
     */
    public function processShipping(Request $request)
    {
        $user = auth()->user();
        $isPickup = $request->delivery_method === 'pickup'
            && app(\App\Services\ModeService::class)->effectiveMode($user) === 'employee'
            && $user->isActiveEmployee();

        if ($isPickup) {
            $request->validate([
                'phone' => 'required|string|max:20',
                'recipient_name' => 'nullable|string|max:255',
            ]);

            // Ambil sendiri di pabrik: tidak ada alamat/kurir/ongkir
            session([
                'checkout_shipping' => [
                    'delivery_method' => 'pickup',
                    'recipient_name' => trim((string) $request->recipient_name) ?: $user->name,   // bisa orang lain yang mengambil
                    'phone' => $request->phone,
                    'address' => null,
                    'shipping_street' => null,
                    'province' => null,
                    'province_id' => null,
                    'city' => null,
                    'city_id' => null,
                    'district' => null,
                    'district_id' => null,
                    'village' => null,
                    'village_id' => null,
                    'postal_code' => null,
                    'shipping_courier' => null,
                    'shipping_service' => null,
                    'shipping_cost' => 0,
                    'shipping_etd' => null,
                    'destination_city_id' => null,
                    'notes' => $request->notes,
                ]
            ]);

            return redirect()->route('checkout.payment');
        }

        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'shipping_street' => 'required|string|min:5|max:500',   // alamat jalan (wajib)
            'address' => 'nullable|string|max:255',                  // patokan (boleh kosong, sesuai tampilan)
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'district' => 'required|string|max:20',
            'village' => 'nullable|string|max:20',
            'shipping_courier' => 'required|string|max:20',
            'shipping_service' => 'required|string|max:50',
            'shipping_cost' => 'required|numeric|min:0',
        ]);

        // Ongkir tidak dipercaya dari browser: hitung ulang di server (kurir, layanan, tujuan, dan berat dari keranjang).
        $rajaOngkir = app(RajaOngkirService::class);
        try {
            $weight = $rajaOngkir->selectedCartWeight(auth()->id());
            if ($weight < 1) {
                throw ShippingException::invalid(__('messages.checkout_cart_empty'));
            }

            $destination = $rajaOngkir->destinationFromLocal($request->village, $request->district);
            $verified = $rajaOngkir->verifyQuote(
                $destination,
                $weight,
                $request->shipping_courier,
                $request->shipping_service,
                (int) round((float) $request->shipping_cost)
            );
        } catch (ShippingException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Simpan data shipping ke session - STORE NAMA BUKAN ID
        session([
            'checkout_shipping' => [
                'delivery_method' => 'delivery',
                'recipient_name' => $request->recipient_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'shipping_street' => $request->shipping_street,
                'province' => $request->province_name, // SIMPAN NAMA, BUKAN ID
                'province_id' => $request->province,   // SIMPAN ID TERPISAH
                'city' => $request->city_name,         // SIMPAN NAMA, BUKAN ID
                'city_id' => $request->city,           // SIMPAN ID TERPISAH
                'district' => $request->district_name,
                'district_id' => $request->district,
                'village' => $request->village_name,
                'village_id' => $request->village,
                'postal_code' => $request->postal_code,
                'shipping_courier' => $verified['courier'],
                'shipping_service' => $verified['service'],
                'shipping_cost' => $verified['cost'],
                'shipping_etd' => $verified['etd'],
                'destination_city_id' => $verified['destination_id'], // ID tujuan Komerce -> orders.rajaongkir_destination_id
                'notes' => $request->notes,
            ]
        ]);

        // Auto-save address if checkbox is checked
        if ($request->boolean('save_address')) {
            $user = auth()->user();

            // Check if address already exists (compare key fields)
            // Dibandingkan tanpa peduli huruf besar/kecil, spasi ganda, atau format nomor HP
            $norm = fn ($v) => preg_replace('/\s+/', ' ', mb_strtolower(trim((string) $v)));
            $digits = fn ($v) => preg_replace('/\D+/', '', (string) $v);
            $existingAddress = $user->addresses()->get()->first(fn ($a) =>
                $norm($a->recipient_name) === $norm($request->recipient_name)
                && $digits($a->phone) === $digits($request->phone)
                && $norm($a->street) === $norm($request->shipping_street)
                && $norm($a->city_name) === $norm($request->city_name)
                && $norm($a->district) === $norm($request->district_name)
                && $norm($a->village) === $norm($request->village_name));

            if (!$existingAddress) {
                $addressCount = $user->addresses()->count();

                // Penuh: lewati penyimpanan saja. Checkout tidak boleh tertahan hanya karena daftar alamat sudah penuh.
                if ($addressCount >= \App\Models\User\UserAddress::MAX_PER_USER) {
                    session()->flash('info', 'Alamat tidak disimpan karena sudah ' . \App\Models\User\UserAddress::MAX_PER_USER . ' alamat tersimpan. Hapus salah satu di menu Alamat Saya kalau mau menyimpan yang baru.');
                    return redirect()->route('checkout.payment');
                }

                // Yang baru menjadi alamat utama hanya bila belum ada alamat utama
                $hasDefault = $user->addresses()->where('is_default', true)->exists();

                $user->addresses()->create([
                    'label' => \Illuminate\Support\Str::limit('Alamat ' . ($request->city_name ?: ($addressCount + 1)), 40, ''),
                    'recipient_name' => $request->recipient_name,
                    'phone' => $request->phone,
                    'street' => $request->shipping_street,
                    'address' => $request->address,
                    'province_name' => $request->province_name,
                    'city_name' => $request->city_name,
                    'district' => $request->district_name,
                    'village' => $request->village_name,
                    'postal_code' => $request->postal_code,
                    'notes' => $request->notes,
                    'is_default' => !$hasDefault,
                ]);
            }
            // Alamat yang sama sudah tersimpan: tidak diubah, alamat utama pilihan pengguna tetap
        }

        return redirect()->route('checkout.payment');
    }

    /**
     * Step 2: Ringkasan + Voucher + Konfirmasi
     */
    public function payment()
    {
        $shipping = session('checkout_shipping');
        if (!$shipping) {
            return redirect()->route('checkout.index')->with('error', __('messages.checkout_fill_address_first'));
        }

        $cartItems = $this->getCartItems();
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', __('messages.checkout_cart_empty'));
        }

        $subtotal = array_sum(array_column($cartItems, 'subtotal'));
        $shippingCost = (int) $shipping['shipping_cost'];
        $isPickup = ($shipping['delivery_method'] ?? 'delivery') === 'pickup';

        $vouchers = session('checkout_vouchers', []);
        $productVoucher = $vouchers['product'] ?? null;
        $shippingVoucher = $vouchers['shipping'] ?? null;

        // Shipping voucher makes no sense for pickup (no shipping cost to discount) — drop it silently.
        if ($isPickup && $shippingVoucher) {
            unset($vouchers['shipping']);
            session(['checkout_vouchers' => $vouchers]);
            $shippingVoucher = null;
        }

        $voucherDiscount = $productVoucher ? $productVoucher->calculateDiscount($subtotal, $shippingCost) : 0;
        $shippingVoucherDiscount = $shippingVoucher ? $shippingVoucher->calculateDiscount($subtotal, $shippingCost) : 0;

        $total = $subtotal - $voucherDiscount + $shippingCost - $shippingVoucherDiscount;

        // Voucher aktif yang bisa dipilih user, dipisah per scope, lengkap dengan status eligible-nya
        // berdasarkan subtotal keranjang saat ini (mirip badge "berlaku"/"kurang belanja" di Shopee/Tokopedia).
        $activeVouchers = Voucher::active()->orderByDesc('created_at')->get();
        $availableVouchers = $activeVouchers
            ->reject(fn (Voucher $v) => $isPickup && $v->scope === 'shipping')
            ->reject(fn (Voucher $v) => $v->usage_limit && $v->usage_count >= $v->usage_limit)
            ->reject(function (Voucher $v) {
                if (!$v->usage_limit_per_user) return false;
                return VoucherUsage::where('voucher_id', $v->id)->where('user_id', auth()->id())->count() >= $v->usage_limit_per_user;
            })
            ->map(function (Voucher $v) use ($subtotal, $shippingCost) {
                $eligible = !$v->min_purchase || $subtotal >= $v->min_purchase;
                return [
                    'voucher' => $v,
                    'eligible' => $eligible,
                    'shortfall' => $eligible ? 0 : ((float) $v->min_purchase - $subtotal),
                    'preview_discount' => $v->calculateDiscount($subtotal, $shippingCost),
                ];
            });
        $productVouchers = $availableVouchers->filter(fn ($x) => $x['voucher']->scope !== 'shipping')->values();
        $shippingVouchers = $availableVouchers->filter(fn ($x) => $x['voucher']->scope === 'shipping')->values();

        return view('checkout.payment', compact(
            'cartItems', 'subtotal', 'shippingCost', 'shipping', 'isPickup',
            'productVoucher', 'shippingVoucher', 'voucherDiscount', 'shippingVoucherDiscount', 'total',
            'productVouchers', 'shippingVouchers'
        ));
    }

    /**
     * Apply voucher. Scope (product/shipping) is auto-detected from the voucher itself,
     * so one code slot can hold at most one product voucher + one shipping voucher at a time.
     */
    public function applyVoucher(Request $request)
    {
        $request->validate(['voucher_code' => 'required|string']);

        $voucher = Voucher::where('code', strtoupper($request->voucher_code))->first();

        if (!$voucher) {
            return $this->voucherResponse($request, false, __('messages.checkout_voucher_not_found'));
        }

        $shipping = session('checkout_shipping');
        if ($voucher->scope === 'shipping' && ($shipping['delivery_method'] ?? 'delivery') === 'pickup') {
            return $this->voucherResponse($request, false, __('messages.checkout_voucher_shipping_not_applicable_pickup'));
        }

        $cartItems = $this->getCartItems();
        $subtotal = array_sum(array_column($cartItems, 'subtotal'));

        $error = $voucher->validationError($subtotal, auth()->id());
        if ($error) {
            return $this->voucherResponse($request, false, $error);
        }

        $vouchers = session('checkout_vouchers', []);
        $vouchers[$voucher->scope] = $voucher;
        session(['checkout_vouchers' => $vouchers]);

        return $this->voucherResponse($request, true, __('messages.checkout_voucher_applied'));
    }

    public function removeVoucher(Request $request)
    {
        $scope = in_array($request->input('scope'), ['product', 'shipping']) ? $request->input('scope') : 'product';

        $vouchers = session('checkout_vouchers', []);
        unset($vouchers[$scope]);
        session(['checkout_vouchers' => $vouchers]);

        return $this->voucherResponse($request, true, __('messages.checkout_voucher_removed'));
    }

    private function voucherResponse(Request $request, bool $success, string $message)
    {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => $success, 'message' => $message]);
        }

        return $success ? back()->with('voucher_success', $message) : back()->with('voucher_error', $message);
    }

    /**
     * Step 2 -> Buat Order
     */
    public function store(Request $request)
    {
        $shipping = session('checkout_shipping');
        if (!$shipping) {
            return redirect()->route('checkout.index');
        }

        $cartItems = $this->getCartItems();
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', __('messages.checkout_cart_empty'));
        }

        $user = auth()->user();

        $activeMode = app(\App\Services\ModeService::class)->effectiveMode($user);

        // Pricing based on mode
        // - customer/affiliate: retail price (discount_price if available)
        // - dropshipper: 85% of HET (15% discount)
        // - employee: 60% of HET (or employee's individual rate)
        $employeeDiscount = $activeMode === 'employee'
            && app(\App\Services\ModeService::class)->employeeDiscountApplies($user);
        // Hanya transaksi yang benar-benar berdiskon karyawan yang menghabiskan jatah bulanan
        $modeUsed = ($activeMode === 'employee' && !$employeeDiscount) ? 'customer' : $activeMode;

        $subtotal = 0;
        $orderItems = [];
        foreach ($cartItems as $item) {
            $product = $item['product'];
            $basePrice = $product->discount_price ?? $product->price;

            if ($activeMode === 'dropshipper' && $user->isDropshipper()) {
                // 85% of HET (15% discount)
                $itemPrice = round((float) $product->price * 0.85);
            } elseif ($employeeDiscount) {
                // 60% of HET (or employee's individual rate)
                $rate = $user->employeeProfile?->employee_rate ?? 60;
                $itemPrice = round((float) $product->price * ($rate / 100));
            } else {
                // Harga toko, atau harga peringkat untuk mitra FAFGEN
                $itemPrice = \App\Services\Fafra\MemberPrice::for($user, $product, (float) $basePrice);
            }

            $itemSubtotal = $itemPrice * $item['quantity'];
            $subtotal += $itemSubtotal;
            $orderItems[] = [
                'product'  => $product,
                'quantity' => $item['quantity'],
                'price'    => $itemPrice,
                'subtotal' => $itemSubtotal,
            ];
        }

        $totalWeight = array_sum(array_map(fn($item) => ($item['product']->weight ?? 200) * $item['quantity'], $cartItems));

        // Cek ulang ongkir dengan berat keranjang saat ini (keranjang bisa berubah setelah langkah pengiriman).
        if (($shipping['delivery_method'] ?? 'delivery') !== 'pickup') {
            $destinationId = (int) ($shipping['destination_city_id'] ?? 0);
            if ($destinationId < 1) {
                return redirect()->route('checkout.index')->with('error', 'Silakan pilih ulang layanan pengiriman.');
            }

            try {
                $verified = app(RajaOngkirService::class)->verifyRate(
                    $destinationId,
                    $totalWeight,
                    (string) $shipping['shipping_courier'],
                    (string) $shipping['shipping_service'],
                    (int) $shipping['shipping_cost']
                );
            } catch (ShippingException $e) {
                return redirect()->route('checkout.index')->with('error', $e->getMessage());
            }

            $shipping['shipping_cost'] = $verified['cost'];
            $shipping['shipping_etd'] = $verified['etd'];
        }

        $shippingCost = (int) $shipping['shipping_cost'];

        // Voucher di session hanya penanda: muat ulang dari database dan validasi lagi (nilai, masa berlaku, kuota)
        $vouchers = session('checkout_vouchers', []);
        $voucher = isset($vouchers['product']) ? Voucher::find($vouchers['product']->id) : null;
        $shippingVoucher = isset($vouchers['shipping']) ? Voucher::find($vouchers['shipping']->id) : null;
        foreach ([$voucher, $shippingVoucher] as $v) {
            if ($v && ($error = $v->validationError($subtotal, $user->id))) {
                return redirect()->route('checkout.payment')->with('voucher_error', $error);
            }
        }

        $voucherDiscount = $voucher ? $voucher->calculateDiscount($subtotal, $shippingCost) : 0;
        $voucherCode = $voucher->code ?? null;

        $shippingVoucherDiscount = $shippingVoucher ? $shippingVoucher->calculateDiscount($subtotal, $shippingCost) : 0;
        $shippingVoucherCode = $shippingVoucher->code ?? null;

        $total = $subtotal - $voucherDiscount + $shippingCost - $shippingVoucherDiscount;

        // Inisialisasi dulu supaya variabel selalu terdefinisi untuk semua role (customer/affiliate/distributor/dropshipper/employee).
        $affiliateId = null;
        $referralCode = null;

        // Affiliate/Distributor AUTO-KOMISI dari belanja sendiri
        // Jika affiliate_id dari session (link referral) kosong, cek apakah user punya profile aktif
        // Affiliate/Distributor belanja langsung tanpa klik link tetap dapat komisi seperti cashback
        if ($user->isAffiliate() && !in_array($activeMode, ['dropshipper', 'employee'])) {
            // User affiliate, mode bukan dropshipper/employee → auto-komisi dari belanja sendiri
            $affiliateId = $user->affiliate->id;
        } elseif ($user->distributor && !in_array($activeMode, ['dropshipper', 'employee'])) {
            // User distributor, mode bukan dropshipper/employee → auto-komisi dari belanja sendiri.
            // orders.affiliate_id menunjuk tabel affiliates, jadi pakai baris affiliate milik distributor (bukan id distributor).
            $affiliateId = \App\Models\Affiliate\Affiliate::where('user_id', $user->id)->value('id');
        }

        // Session referral dari link ( affiliate_id dari link affiliate lain / distributor lain )
        // Ini untuk tracking komisi dari referral orang lain
        if (!$affiliateId) {
            $affiliateId = session('referral_affiliate_id');
            // Pengajak yang dinonaktifkan setelah link diklik tidak menerima penjualan baru
            if ($affiliateId && !\App\Models\Affiliate\Affiliate::active()->whereKey($affiliateId)->exists()) {
                $affiliateId = null;
                session()->forget(['referral_code', 'referral_affiliate_id', 'referral_distributor_id', 'referral_type']);
            }
        }
        $referralCode = session('referral_code');

        // Dropshipper & Employee checkout: TIDAK dapat komisi affiliate/dropshipper
        // Dropshipper fokus jualan di platform lain, employee fokus belanja dengan diskon
        if (in_array($activeMode, ['dropshipper', 'employee'])) {
            $affiliateId = null;
            $referralCode = null;
        }

        // Pesanan, item, voucher, dan pemesanan stok satu paket: gagal di mana pun, semuanya dibatalkan
        \DB::beginTransaction();
        try {
        $order = Order::create([
            'order_number' => 'RL-' . strtoupper(Str::random(8)),
            'user_id' => auth()->id(),
            'affiliate_id' => $affiliateId,
            'referral_code' => $referralCode,
            'status' => 'pending_payment',
            'mode_used' => $modeUsed,
            'delivery_method' => $shipping['delivery_method'] ?? 'delivery',
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'shipping_courier' => $shipping['shipping_courier'],
            'shipping_service' => $shipping['shipping_service'],
            'shipping_etd' => $shipping['shipping_etd'] ?? null,
            'shipping_weight' => $totalWeight,
            'voucher_code' => $voucherCode,
            'voucher_discount' => $voucherDiscount,
            'shipping_voucher_code' => $shippingVoucherCode,
            'shipping_voucher_discount' => $shippingVoucherDiscount,
            'total' => $total,
            'payment_status' => 'unpaid',
            'payment_gateway' => 'midtrans',
            'payment_expired_at' => now()->addHours(24),
            'shipping_address' => $shipping['address'],
            'shipping_street' => $shipping['shipping_street'] ?? null,
            'shipping_city' => $shipping['city'],
            'shipping_district' => $shipping['district'] ?? null,
            'shipping_village' => $shipping['village'] ?? null,
            'shipping_province' => $shipping['province'],
            'shipping_postal_code' => $shipping['postal_code'],
            'rajaongkir_destination_id' => $shipping['destination_city_id'] ?? null,
            'phone' => $shipping['phone'],
            'recipient_name' => $shipping['recipient_name'] ?? $user->name,
            'notes' => $shipping['notes'] ?? null,
        ]);

        foreach ($orderItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'product_price' => $item['price'],
                'het_price' => $item['product']->price, // HET saat ini dibekukan: dasar komisi = HET x qty walau harga berubah nanti
                'quantity' => $item['quantity'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        foreach ([[$voucher, $voucherDiscount], [$shippingVoucher, $shippingVoucherDiscount]] as [$usedVoucher, $usedDiscount]) {
            if (!$usedVoucher) continue;
            // Kunci baris voucher lalu cek kuota lagi supaya dua checkout bersamaan tidak lolos bersama
            $locked = Voucher::lockForUpdate()->find($usedVoucher->id);
            if (!$locked || $locked->validationError($subtotal, $user->id)) {
                throw new \RuntimeException('voucher');
            }
            VoucherUsage::create([
                'voucher_id' => $usedVoucher->id,
                'user_id' => auth()->id(),
                'order_id' => $order->id,
                'discount_amount' => $usedDiscount,
            ]);
            $usedVoucher->increment('usage_count');
        }
        \App\Services\StockService::reserveForOrder($order);
        \DB::commit();
        } catch (\App\Services\InsufficientStockException $e) {
            \DB::rollBack();
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            \DB::rollBack();
            if ($e instanceof \RuntimeException && $e->getMessage() === 'voucher') {
                return redirect()->route('checkout.payment')->with('voucher_error', __('messages.checkout_voucher_usage_limit_reached'));
            }
            throw $e;
        }
        session()->forget('checkout_vouchers');

        // Sync order to POS (creates draft transaction)
        app(\App\Services\PosService::class)->createTransaction($order);

        $this->clearCart();
        session()->forget('checkout_shipping');

        // Redirect to payment page with Midtrans
        return redirect()->route('payment.pay', $order->order_number);
    }

    private function getCartItems(): array
    {
        $user = auth()->user();
        $activeMode = $user ? app(\App\Services\ModeService::class)->effectiveMode($user) : 'customer';

        $cart = Cart::where('user_id', auth()->id())
            ->with(['items.product'])
            ->first();

        if (!$cart) return [];

        return $cart->items->where('is_selected', true)->map(function ($item) use ($activeMode, $user) {
            $product = $item->product;
            $itemPrice = $this->getModePrice($product, $activeMode, $user);

            return [
                'id' => $item->id,
                'product' => $item->product,
                'quantity' => $item->quantity,
                'unit_price' => $itemPrice,
                'subtotal' => $itemPrice * $item->quantity,
            ];
        })->toArray();
    }

    private function getModePrice($product, string $activeMode, $user = null): float
    {
        $hetPrice = (float) $product->price;

        // Dropshipper: 85% of HET (15% discount)
        if ($activeMode === 'dropshipper' && $user && $user->isDropshipper()) {
            return round($hetPrice * 0.85);
        }

        // Employee: HANYA saat mode karyawan dan jatah transaksi bulan ini masih ada (default 60% = diskon 40%)
        $isEmployee = $user && $activeMode === 'employee' && app(\App\Services\ModeService::class)->employeeDiscountApplies($user);
        if ($isEmployee) {
            $rate = $user->employeeProfile?->employee_rate ?? 60;
            return round($hetPrice * ($rate / 100));
        }

        // Customer: harga toko; mitra FAFGEN: harga peringkatnya
        return \App\Services\Fafra\MemberPrice::for($user, $product, (float) ($product->discount_price ?? $product->price));
    }

    private function clearCart(): void
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        if ($cart) {
            $cart->items()->where('is_selected', true)->delete();
        }
    }
}
