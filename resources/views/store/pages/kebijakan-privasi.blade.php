@extends('layouts.store')
@section('title', 'Kebijakan Privasi')

@section('content')
<x-info-page title="Kebijakan Privasi">
    <p class="text-xs text-muted">Terakhir diperbarui: November 2026</p>
    <p>Kami menghargai privasimu. Halaman ini menjelaskan data apa yang kami kumpulkan dan untuk apa.</p>

    <h2>Data yang kami kumpulkan</h2>
    <ul>
        <li>Data pesanan: nama, nomor WhatsApp, alamat pengiriman, email (opsional), dan catatan.</li>
        <li>Bukti transfer yang kamu unggah.</li>
        <li>Data akun jika kamu mendaftar: nama, email, nomor WhatsApp, dan password (disimpan dalam bentuk terenkripsi, tidak bisa kami baca).</li>
        <li>Cookie sesi yang dibutuhkan agar keranjang dan login berfungsi.</li>
    </ul>

    <h2>Untuk apa data dipakai</h2>
    <ul>
        <li>Memproses, mengirim, dan melacak pesananmu.</li>
        <li>Menghubungimu soal pesanan lewat WhatsApp atau email.</li>
        <li>Memverifikasi pembayaran dan memproses pengembalian dana bila perlu.</li>
    </ul>

    <h2>Dengan siapa data dibagikan</h2>
    <ul>
        <li>Nama, alamat, dan nomor telepon dibagikan kepada kurir hanya untuk keperluan pengiriman.</li>
        <li>Kami tidak menjual datamu kepada pihak lain.</li>
    </ul>

    <h2>Keamanan dan penyimpanan</h2>
    <ul>
        <li>Bukti transfer disimpan di penyimpanan privat dan hanya dapat dibuka oleh admin.</li>
        <li>Data pesanan disimpan selama diperlukan untuk pencatatan transaksi dan penanganan keluhan.</li>
    </ul>

    <h2>Hakmu</h2>
    <p>
        Kamu dapat meminta koreksi atau penghapusan akun dan datamu dengan menghubungi kami di
        <a href="mailto:{{ config('shop.contact.email') }}">{{ config('shop.contact.email') }}</a>.
    </p>
</x-info-page>
@endsection