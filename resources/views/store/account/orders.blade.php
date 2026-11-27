@extends('layouts.store')
@section('title', 'Riwayat Pesanan')

@section('content')
<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> /
        <a href="{{ route('account.index') }}">Akun</a> /
        <span class="text-ink">Riwayat pesanan</span>
    </nav>

    <h1 class="text-[34px] font-extrabold leading-[1.1] tracking-[-.03em] sm:text-[44px]">
        Riwayat <span class="bg-[linear-gradient(transparent_62%,#C7D3F5_62%)] text-brand">pesanan.</span>
    </h1>

    @include('store.account._tabs')

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('account.orders') }}" class="chip {{ $status === '' ? 'chip-on' : '' }}">Semua</a>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <a href="{{ route('account.orders', ['status' => $key]) }}" class="chip {{ $status === $key ? 'chip-on' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="mb-3 mt-5 text-xs text-muted">Menampilkan {{ $orders->total() }} pesanan</div>

    @forelse ($orders as $order)
        <div class="mb-3"><x-order-card :order="$order" /></div>
    @empty
        <div class="rounded-2xl border border-line bg-surface px-6 py-14 text-center">
            <p class="font-semibold">Belum ada pesanan{{ $status ? ' dengan status ini' : '' }}.</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary mt-4">Mulai belanja →</a>
        </div>
    @endforelse

    <div class="mt-6 flex justify-center">{{ $orders->links() }}</div>
</main>
@endsection
<div class="mt-8">
    @include('store.account._claim')
</div>