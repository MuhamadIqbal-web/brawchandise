@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
    <a href="{{ route('admin.products.index') }}" class="text-[13px] font-semibold text-brand hover:underline">← Kembali ke produk</a>
    <h1 class="mt-3 text-[32px] font-extrabold tracking-[-.03em]">Tambah produk</h1>
    <p class="mt-1 text-[13px] text-muted">Isi data produk. Produk yang tampil di katalog langsung bisa dibeli.</p>
    @include('admin.products._form')
@endsection