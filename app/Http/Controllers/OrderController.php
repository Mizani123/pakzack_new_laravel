<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderInvoiceMail;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Simpan order baru (dari menu/cart).
     */
      public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string',
            'quantity'  => 'required|integer|min:1',
            'price'     => 'required|numeric|min:0',
        ]);

        Order::create([
            'user_id'   => Auth::id(),
            'item_name' => $request->item_name,
            'quantity'  => $request->quantity,
            'price'     => $request->price,
            'status'    => 'menunggu',
        ]);

        return redirect('/orders')->with('success', 'Order berjaya dibuat!');
    }

    /**
     * Customer tengok order dia.
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('orders', compact('orders'));
    }

    /**
     * Admin tengok semua order pelanggan.
     */
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    /**
     * Rider tengok order (yang masih pending/processing).
     */
    public function riderOrders()
    {
        $orders = Order::whereIn('status', ['pending', 'processing'])
            ->where('created_at', '>=', now()->subDay()) // hanya order dalam 24 jam
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('rider', compact('orders'));
    }

    /**
     * Admin / Rider kemaskini status order.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berjaya dikemaskini!');
    }

    /**
     * Papar halaman checkout.
     */
    public function showCheckoutPage()
    {
        $userId = Auth::id();
        $cartItems = Cart::where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Cart anda kosong!');
        }

        $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        return view('checkout', compact('cartItems', 'total'));
    }

    /**
     * Proses checkout dan simpan order baru.
     */
    public function checkout(Request $request)
    {
        $userId = Auth::id();
        $cartItems = \App\Models\Cart::where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Cart kosong, tak boleh checkout.');
        }

        // Kalau belum isi form checkout, paparkan dulu
        if ($request->isMethod('get')) {
            return view('checkout', compact('cartItems'));
        }

        // Validate form data
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // ✅ Tukar cart items jadi array untuk JSON
        $itemData = [];
        foreach ($cartItems as $item) {
            $itemData[] = [
                'item_name' => $item->item_name,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ];
        }

        // ✅ Jumlah keseluruhan
        $total = collect($itemData)->sum(fn($item) => $item['price'] * $item['quantity']);

        // ✅ Simpan order
        $order = new \App\Models\Order();
        $order->user_id = $userId;
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->notes = $request->notes;
        $order->items = json_encode($itemData);
        $order->total = $total;
        $order->status = 'menunggu';
        $order->save();

        // Hantar emel kepada customer & admin
        Mail::to($request->user()->email)->send(new OrderInvoiceMail($order, $request->user()));
        Mail::to('mizanimordani139@gmail.com')->send(new OrderInvoiceMail($order, $request->user()));

        // ✅ Kosongkan cart selepas checkout
        \App\Models\Cart::where('user_id', $userId)->delete();

        return redirect()->route('orders')->with('success', 'Checkout berjaya! Pesanan anda sedang diproses.');
    }
}
