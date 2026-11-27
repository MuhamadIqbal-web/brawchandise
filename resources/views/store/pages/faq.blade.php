@extends('layouts.store')
@section('title', 'FAQ')

@section('content')
@php
    $p = config('shop.policy');
    $faqs = [
        ['Bagaimana cara memesan?', 'Pilih produk, masukkan ke keranjang, lalu checkout. Kamu tidak wajib punya akun. Isi data penerima, buat pesanan, lalu transfer sesuai total yang tertera.'],
        ['Kenapa total transfer ada angka tambahan di belakang?', 'Itu kode unik 3 digit agar pembayaranmu mudah kami cocokkan. Transfer harus sesuai total persis, termasuk kode uniknya.'],
        ['Berapa lama batas waktu pembayaran?', 'Pesanan yang belum dibayar dibatalkan otomatis setelah '.config('shop.order_expiry_hours').' jam. Batas waktunya tertera di halaman pesananmu.'],
        ['Bukti transferku ditolak. Apa yang harus dilakukan?', 'Buka halaman pesananmu. Alasan penolakan tertera di sana. Unggah ulang bukti yang benar, atau hubungi kami lewat WhatsApp.'],
        ['Bagaimana cara melacak pesanan?', 'Buka menu Lacak Pesanan, lalu masukkan nomor invoice dan nomor WhatsApp yang dipakai saat checkout. Kalau punya akun, semua pesananmu ada di menu Akun.'],
        ['Berapa ongkos kirim?', 'Ongkir flat sesuai kota tujuan dan sudah termasuk di total transfer. Kalau kotamu belum ada di daftar, hubungi kami lewat WhatsApp.'],
        ['Bisakah ambil langsung di kampus?', 'Bisa. Pilih "Ambil di kampus" saat checkout, tanpa ongkir. Kami akan menghubungimu lewat WhatsApp untuk mengatur waktu dan tempat serah terima.'],
        ['Berapa lama pesanan diproses?', 'Sekitar '.$p['processing_days'].' hari kerja setelah pembayaran terverifikasi, di luar waktu pengiriman kurir.'],
        ['Bisakah membatalkan pesanan?', 'Bisa, selama pesanan belum diverifikasi, langsung dari halaman pesanan. Kalau sudah diverifikasi atau sudah transfer, hubungi kami lewat WhatsApp.'],
        ['Bagaimana kalau ukuran tidak cocok atau barang bermasalah?', 'Hubungi kami dalam '.$p['return_days'].' hari setelah barang diterima. Lihat Syarat & Ketentuan untuk detailnya.'],
    ];
@endphp

<x-info-page title="Pertanyaan umum">
    <div class="flex flex-col gap-3">
        @foreach ($faqs as [$q, $a])
            <details class="group rounded-xl border border-line px-4 py-3">
                <summary class="cursor-pointer list-none font-semibold text-ink">{{ $q }}</summary>
                <p class="mt-2 text-[13px]">{{ $a }}</p>
            </details>
        @endforeach
    </div>

    <p class="mt-2">
        Belum terjawab? Hubungi kami lewat
        <a href="https://wa.me/{{ config('shop.contact.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>.
    </p>
</x-info-page>
@endsection