<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class MerchantOrderController extends Controller
{
    public function index()
    {
        $profile = Auth::user()->merchantProfile;
        if (!$profile) {
            return redirect()->route('merchant.profile.edit')
                ->with('error', 'Lengkapi profil katering terlebih dahulu untuk melihat daftar pesanan.');
        }

        $orders = Order::with(['customer', 'menu'])
            ->where('merchant_id', $profile->id)
            ->latest()
            ->get();

        return view('merchant.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $profile = Auth::user()->merchantProfile;
        if (!$profile || $order->merchant_id !== $profile->id) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan ' . $order->invoice_number . ' diperbarui.');
    }
}
