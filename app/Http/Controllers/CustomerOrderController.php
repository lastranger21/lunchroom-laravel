<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Menu; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Str; 

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['merchant', 'menu'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.orders.index', compact('orders'));
    }

    public function create(Menu $menu)
    {
        $menu->load('merchant');
        return view('customer.orders.create', compact('menu'));
    }

    public function store(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'quantity'      => ['required', 'integer', 'min:1', 'max:5000'],
            'delivery_date' => ['required', 'date', 'after_or_equal:today'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::beginTransaction();

            $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            $totalPrice = $menu->price * $validated['quantity'];

            $order = Order::create([
                'invoice_number' => $invoiceNumber,
                'customer_id'    => Auth::id(),
                'merchant_id'    => $menu->merchant_id,
                'menu_id'        => $menu->id,
                'quantity'       => $validated['quantity'],
                'delivery_date'  => $validated['delivery_date'],
                'total_price'    => $totalPrice,
                'status'         => 'pending',
                'notes'          => $validated['notes'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('invoice.show', $order->invoice_number)
                ->with('success', 'Pesanan berhasil dibuat! Berikut adalah invoice Anda.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }
    }
}
