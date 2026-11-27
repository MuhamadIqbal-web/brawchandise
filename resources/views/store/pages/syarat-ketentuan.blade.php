@extends('layouts.store')
@section('title', 'Syarat & Ketentuan')

@section('content')
@php $p = config('shop.policy'); @endphp

<x-info-page title="Syarat & Ketentuan">
    <p class="text-xs text-muted">Terakhir diperbarui: November 2026</p>
    <p>Dengan membuat pesanan di Brawchandise, kamu menyetujui ketentuan berikut.</p>

    <h2>1. Pemesanan dan harga</h2>
    <ul>
        <li>Harga yang tertera dalam Rupiah. Harga dan ketersediaan stok dapat berubah sewaktu-waktu sebelum pesanan dibayar.</li>
        <li>Stok baru dikurangi setelah pembayaranmu kami verifikasi. Jika stok ternyata tidak mencukupi saat verifikasi, kami akan menghubungimu dan mengembalikan pembayaranmu.</li>
    </ul>

    <h2>2. Pembayaran</h2>
    <ul>
        <li>Pembayaran lewat transfer bank ke rekening yang tertera di halaman pesanan, sesuai total termasuk kode unik.</li>
        <li>Pesanan yang belum dibayar dibatalkan otomatis setelah {{ config('shop.order_expiry_hours') }} jam.</li>
        <li>Pesanan diproses setelah bukti pembayaran kami verifikasi. Bukti yang tidak sesuai dapat ditolak, dan kamu bisa mengunggah ulang.</li>
    </ul>

    <h2>3. Pengiriman dan pengambilan</h2>
    <ul>
        <li>Ongkos kirim flat sesuai kota tujuan dan sudah termasuk di total pembayaran.</li>
        <li>Pesanan diproses sekitar {{ $p['processing_days'] }} hari kerja setelah pembayaran terverifikasi. Lama pengiriman bergantung pada kurir.</li>
        <li>Nomor resi diberikan setelah pesanan dikirim. Kami tidak bertanggung jawab atas keterlambatan di luar kendali kami, misalnya gangguan kurir.</li>
        <li>Untuk "Ambil di kampus", waktu dan tempat serah terima disepakati lewat WhatsApp.</li>
        <li>Pastikan alamat dan nomor WhatsApp benar. Kesalahan data dari pembeli di luar tanggung jawab kami.</li>
    </ul>

    <h2>4. Pembatalan</h2>
    <ul>
        <li>Kamu dapat membatalkan pesanan sendiri selama belum diverifikasi.</li>
        <li>Jika kamu sudah transfer lalu membatalkan, pengembalian dana kami proses manual setelah kamu menghubungi kami.</li>
        <li>Pesanan yang sudah diverifikasi dan diproses hanya dapat dibatalkan atas persetujuan kami.</li>
    </ul>

    <h2>5. Penukaran dan keluhan</h2>
    <ul>
        <li>Laporkan barang yang rusak, cacat, atau tidak sesuai pesanan maksimal {{ $p['return_days'] }} hari setelah barang diterima, disertai foto atau video unboxing.</li>
        <li>Penukaran ukuran bergantung pada ketersediaan stok. Barang harus dalam kondisi baru, belum dipakai, dan label masih utuh.</li>
        <li>Selisih ongkir penukaran karena kesalahan pembeli ditanggung pembeli.</li>
    </ul>

    <h2>6. Perubahan ketentuan</h2>
    <p>Kami dapat memperbarui ketentuan ini sewaktu-waktu. Ketentuan yang berlaku adalah versi yang tampil saat pesanan dibuat.</p>

    <h2>7. Kontak</h2>
    <p>
        Pertanyaan tentang ketentuan ini dapat dikirim ke
        <a href="mailto:{{ config('shop.contact.email') }}">{{ config('shop.contact.email') }}</a>
        atau lewat WhatsApp.
    </p>
</x-info-page>
@endsection
