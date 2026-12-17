<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function show(Order $order)
    {
        $user = Auth::user();
        $isCustomer = $order->customer_id === $user->id;
        $isMerchant = $user->merchantProfile && $order->merchant_id === $user->merchantProfile->id;

        if (!$isCustomer && !$isMerchant) {
            abort(403, 'access denied');
        }

        $order->load(['customer', 'merchant', 'menu']);

        return view('invoices.show', compact('order'));
    }
}
