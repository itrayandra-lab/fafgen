<?php

namespace App\Models\ContentCreator;

use App\Models\Ecommerce\Product;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentSampleRequest extends Model
{
    protected $table = 'content_creator_sample_requests';

    protected $fillable = [
        'content_creator_id', 'product_id', 'quantity', 'notes',
        'status', 'admin_notes', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'stock_reserved' => 'boolean',
    ];

    public function contentCreator(): BelongsTo
    {
        return $this->belongsTo(ContentCreator::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
