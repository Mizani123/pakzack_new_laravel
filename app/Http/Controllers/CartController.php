<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tambah item ke cart
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string',
            'price'     => 'required|numeric|min:0',
            'quantity'  => 'required|integer|min:1',
        ]);

        $existing = Cart::where('user_id', Auth::id())
            ->where('item_name', $request->item_name)
            ->first();

        if ($existing) {
            // Kalau dah ada, update quantity
            $existing->quantity += $request->quantity;
            $existing->save();
        } else {
            // Kalau belum ada, buat baru
            Cart::create([
                'user_id'   => Auth::id(),
                'item_name' => $request->item_name,
                'price'     => $request->price,
                'quantity'  => $request->quantity,
            ]);
        }

        return redirect()->route('cart')->with('success', 'Produk berjaya ditambah ke cart!');
    }


    /**
     * Papar semua cart user
     */
    public function viewCart()
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();
        return view('cart', compact('cartItems'));
    }

    /**
     * Buang item dari cart
     */
    public function removeItem($id)
    {
        $item = Cart::where('id', $id)->where('user_id', Auth::id())->first();

        if ($item) {
            $item->delete();
            return redirect()->route('cart')->with('success', 'Item dibuang dari cart!');
        }

        return redirect()->route('cart')->with('error', 'Item tidak dijumpai!');
    }

    /**
     * Kosongkan cart
     */
    public function clearCart()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->route('cart')->with('success', 'Cart dikosongkan!');
    }

    public function getCartCount()
    {
        $count = \App\Models\Cart::where('user_id', Auth::id())->count();
        return response()->json(['count' => $count]);
    }

}
