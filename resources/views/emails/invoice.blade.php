@component('mail::message')
# 🧾 Resit Pesanan Anda

Terima kasih kerana membuat pesanan dengan **Ayam Segar Pak Zack**, {{ $user->name }}!

**Maklumat Pesanan:**
- Nombor Pesanan: {{ $order->id }}
- Tarikh: {{ $order->created_at->format('d/m/Y H:i') }}
- Status: {{ ucfirst($order->status) }}

**Senarai Item:**
@php
    $items = json_decode($order->items, true);
@endphp

@component('mail::table')
| Item | Kuantiti | Harga (RM) |
|------|-----------|-------------|
@foreach ($items as $item)
| {{ $item['item_name'] }} | {{ $item['quantity'] }} | {{ number_format($item['price'], 2) }} |
@endforeach
@endcomponent

**Jumlah Keseluruhan:** RM{{ number_format($order->total, 2) }}

---

**Alamat Penghantaran:**
{{ $user->address }}

---

@component('mail::button', ['url' => url('/orders')])
Lihat Pesanan Saya
@endcomponent

Terima kasih kerana memilih kami!  
**Ayam Segar Pak Zack**  
@endcomponent
