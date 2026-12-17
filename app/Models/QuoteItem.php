<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    /** @use HasFactory<\Database\Factories\QuotesItemsFactory> */
    use HasFactory;

    protected  $fillable = [
        'quote_id',
        'product_id',
        'quantity',
        'unit_price',
        'total'
    ];
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
