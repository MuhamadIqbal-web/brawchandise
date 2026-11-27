@extends('layouts.store')
@section('title', 'Lacak Pesanan')

@section('content')
<main class="wrap flex justify-center py-12">
    <form action="{{ route('track.search') }}" method="POST"
          class="w-full max-w-md rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
        @csrf
        <span class="eyebrow">LACAK</span>
        <h1 class="mt-2 text-[32px] font-extrabold tracking-[-.03em]">Lacak pesanan.</h1>
        <p class="mt-1 text-[13px] text-muted">Masukkan nomor invoice dan nomor WhatsApp yang dipakai saat checkout.</p>

        <div class="mt-6 flex flex-col gap-4">
            <div class="field">
                <label for="invoice_number">Nomor invoice</label>
                <input id="invoice_number" name="invoice_number" value="{{ old('invoice_number') }}" placeholder="BRW-20261117-ABC123" required autofocus
                       class="input uppercase @error('invoice_number') input-error @enderror">
                @error('invoice_number') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="customer_phone">Nomor WhatsApp</label>
                <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="081234567890" required
                       class="input @error('customer_phone') input-error @enderror">
                @error('customer_phone') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        <button class="btn btn-primary mt-6 h-10 w-full">Cari pesanan</button>

        @guest
            <p class="mt-4 text-center text-xs text-muted">
                Punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand">Masuk</a> untuk melihat semua pesananmu.
            </p>
        @endguest
    </form>
</main>
@endsection