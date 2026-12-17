<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuoteReportController extends Controller
{
    public function index(Request $request){


        $quotes = Quote::select(['id', 'folio', 'client_name', 'total', 'status', 'created_at'])
        ->with([
            'items:id,quote_id,product_id,quantity,unit_price,total',
            'items.product:id,sat_key,name'
        ])
        ->where('status', 'approved')
        ->where('created_at', '>=', now()->subDays(30))
        ->orderByDesc('created_at')
        ->limit(200)
        ->get();
    }
}
