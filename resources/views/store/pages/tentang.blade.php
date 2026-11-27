@extends('layouts.store')
@section('title', 'Tentang Kami')

@section('content')
<x-info-page title="Tentang kami">
    <p>
        Brawchandise adalah toko online merchandise bertema Universitas Brawijaya: kaos, hoodie, totebag,
        tumbler, topi, dan perlengkapan lainnya untuk mahasiswa, alumni, dan siapa pun yang bangga dengan Brawijaya.
    </p>

    <h2>Cara kami bekerja</h2>
    <ul>
        <li>Pilih produk dan checkout tanpa harus membuat akun.</li>
        <li>Bayar lewat transfer bank, lalu unggah bukti pembayaran.</li>
        <li>Kami memeriksa pembayaranmu, memproses, lalu mengirim atau menyerahkan pesananmu.</li>
    </ul>

    <h2>Hubungi kami</h2>
    <ul>
        <li>WhatsApp: <a href="https://wa.me/{{ config('shop.contact.whatsapp') }}" target="_blank" rel="noopener">+{{ config('shop.contact.whatsapp') }}</a></li>
        <li>Email: <a href="mailto:{{ config('shop.contact.email') }}">{{ config('shop.contact.email') }}</a></li>
        <li>Instagram: <a href="https://instagram.com/{{ config('shop.contact.instagram') }}" target="_blank" rel="noopener">&#64;{{ config('shop.contact.instagram') }}</a></li>
        <li>Alamat: {{ config('shop.contact.address') }}</li>
    </ul>
</x-info-page>
@endsection