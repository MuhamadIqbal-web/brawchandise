@extends('layouts.admin')
@section('title', 'Ubah Kategori')

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="text-[13px] font-semibold text-brand hover:underline">← Kembali ke kategori</a>
    <h1 class="mt-3 text-[32px] font-extrabold tracking-[-.03em]">Ubah kategori</h1>
    <p class="mt-1 text-[13px] text-muted">Perbarui data kategori, lalu simpan.</p>
    @include('admin.categories._form')
@endsection