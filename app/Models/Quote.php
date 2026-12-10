<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    /** @use HasFactory<\Database\Factories\QuotesFactory> */
    use HasFactory;

    protected $fillable = [
        'folio',
        'client_name',
        'subtotal',
        'tax',
        'total',
        'status'
    ];
}
