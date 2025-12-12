<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Http;

// class PaymentController extends Controller
// {
//     // ✅ Step 1: Create Bill di ToyyibPay
//     public function createBill(Request $request)
//     {
//         // Hardcode contoh data — nanti boleh ganti dengan cart/order sebenar
//         $billAmount = 500; // dalam sen, 500 = RM5.00

//         $response = Http::asForm()->post('https://toyyibpay.com/index.php/api/createBill', [
//             'userSecretKey' => env('TOYYIBPAY_SECRET_KEY'),
//             'categoryCode' => env('TOYYIBPAY_CATEGORY_CODE'),
//             'billName' => 'Pesanan Ayam Segar Pak Zack',
//             'billDescription' => 'Bayaran untuk pesanan pelanggan',
//             'billPriceSetting' => 1,
//             'billPayorInfo' => 1, // ✅ tambah line ni
//             'billAmount' => $billAmount,
//             'billReturnUrl' => env('TOYYIBPAY_RETURN_URL'),
//             'billCallbackUrl' => env('TOYYIBPAY_CALLBACK_URL'),
//             'billExternalReferenceNo' => 'INV' . time(),
//             'billTo' => 'Muhd Mizani',
//             'billEmail' => 'mizanimordani139@gmail.com',
//             'billPhone' => '01154359795',
//         ]);

//         $result = $response->json();

//         // dd($result[0]);

//         if (isset($result[0]['BillCode'])) {
//             $billCode = $result[0]['BillCode'];
//             return redirect("https://toyyibpay.com/{$billCode}");
//         }

//         return back()->with('error', 'Gagal mencipta bil ToyyibPay.');
//     }

//     // ✅ Step 2: Bila pembayaran selesai
//     public function paymentReturn(Request $request)
//     {
//         return view('payment-success', ['data' => $request->all()]);
//     }

//     // ✅ Step 3: Callback dari ToyyibPay (server notification)
//     public function paymentCallback(Request $request)
//     {
//         \Log::info('ToyyibPay Callback:', $request->all());
//         return response()->json(['status' => 'OK']);
//     }
// }

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Cart;
use App\Models\Order;

class PaymentController extends Controller
{
    // ✅ Step 1: Cipta bill berdasarkan cart user
    public function createBill(Request $request)
    {
        $user = Auth::user();

        // Ambil semua item dari cart user
        $cartItems = Cart::where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Cart anda kosong.');
        }

        // Kira jumlah keseluruhan
        $total = 0;
        $items = [];

        foreach ($cartItems as $item) {
            $subTotal = $item->price * $item->quantity;
            $total += $subTotal;

            $items[] = [
                'item_name' => $item->item_name,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ];
        }

        // Simpan order sementara (status pending)
        $order = Order::create([
            'user_id' => $user->id,
            'name'    => $user->name,
            'phone'   => $user->phone ?? $request->phone,
            'address' => $user->address ?? $request->address,
            'items'   => json_encode($items),
            'total'   => $total,
            'status'  => 'pending',
        ]);

        // Tukar RM ke sen
        $billAmount = $total * 100;

        // Panggil API ToyyibPay
        $response = Http::asForm()->post('https://toyyibpay.com/index.php/api/createBill', [
            'userSecretKey'        => env('TOYYIBPAY_SECRET_KEY'),
            'categoryCode'         => env('TOYYIBPAY_CATEGORY_CODE'),
            'billName'             => 'Pesanan Ayam Segar Pak Zack',
            'billDescription'      => 'Pembayaran untuk Order #' . $order->id,
            'billPriceSetting'     => 1,
            'billPayorInfo'        => 1,
            'billAmount'           => $billAmount,
            'billReturnUrl'        => env('TOYYIBPAY_RETURN_URL'),
            'billCallbackUrl'      => env('TOYYIBPAY_CALLBACK_URL'),
            'billExternalReferenceNo' => 'INV' . $order->id,
            'billTo'               => $user->name,
            'billEmail'            => $user->email,
            'billPhone'            => $user->phone ?? '0110000000',
        ]);

        $result = $response->json();

        if (isset($result[0]['BillCode'])) {
            $billCode = $result[0]['BillCode'];

            // Kosongkan cart lepas buat bil
            Cart::where('user_id', $user->id)->delete();

            // Redirect user ke laman pembayaran ToyyibPay
            return redirect("https://toyyibpay.com/{$billCode}");
        }

        return back()->with('error', 'Gagal mencipta bil ToyyibPay.');
    }

    // ✅ Step 2: Halaman bila user dah selesai bayar
    // public function paymentReturn(Request $request)
    // {
    //     // Boleh ambil status dari query ToyyibPay
    //     return view('checkout-success', ['data' => $request->all()]);
    // }

    // ✅ Bila pembayaran selesai (user kembali dari ToyyibPay)
    public function paymentReturn(Request $request)
    {
        // Ambil ID order dari reference ToyyibPay (contoh: INV12 → 12)
        $refNo = $request->input('refno');
        if ($refNo) {
            $orderId = str_replace('INV', '', $refNo);
            $order = \App\Models\Order::find($orderId);

            if ($order) {
                $order->status = 'processing'; // atau 'paid'
                $order->save();
            }
        }

        // ✅ Redirect terus ke halaman My Orders
        return redirect()->route('orders')->with('success', 'Pembayaran berjaya! Pesanan anda sedang diproses.');
    }



    // ✅ Step 3: Callback dari ToyyibPay (update status di server)
    public function paymentCallback(Request $request)
    {
        \Log::info('ToyyibPay Callback:', $request->all());

        // Contoh update order
        if ($request->status_id == 1) { // 1 = Berjaya
            Order::where('id', $request->order_id)->update(['status' => 'completed']);
        }

        return response()->json(['status' => 'OK']);
    }
}

