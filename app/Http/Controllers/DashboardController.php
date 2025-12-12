<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class DashboardController extends Controller
{
    // Papar dashboard + order pelanggan
    public function index()
    {
        $user = Auth::user();

        // Ambil semua order milik user ini
        $orders = Order::where('user_id', $user->id)
                    ->latest()
                    ->take(5) // hanya 5 order terbaru
                    ->get();

        return view('dashboard', compact('user', 'orders'));
    }

    // Kemaskini maklumat profil
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->save(); // inilah sebab button tak jadi sebelum ni

        return redirect()->route('dashboard')->with('success', 'Maklumat profil berjaya dikemaskini!');
    }
}
