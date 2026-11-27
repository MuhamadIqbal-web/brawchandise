@extends('layouts.store')
@section('title', 'Masuk')

@section('content')
<main class="wrap flex justify-center py-12">
    <form action="{{ route('login.submit') }}" method="POST"
          class="w-full max-w-md rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
        @csrf
        <span class="eyebrow">AKUN</span>
        <h1 class="mt-2 text-[32px] font-extrabold tracking-[-.03em]">Masuk.</h1>
        @if (str_contains((string) session('url.intended'), '/checkout'))
    <div class="mt-4 rounded-xl border border-sky bg-soft px-3.5 py-2.5 text-[13px] font-semibold text-brand">
        Masuk atau daftar dulu untuk melanjutkan checkout. Keranjangmu tetap tersimpan.
    </div>
@endif
        <p class="mt-1 text-[13px] text-muted">Lihat riwayat pesanan dan belanja lebih cepat.</p>

        <div class="mt-6 flex flex-col gap-4">
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="input @error('email') input-error @enderror">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required
                       class="input @error('password') input-error @enderror">
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <a href="{{ route('password.request') }}" class="-mt-2 text-xs font-semibold text-brand">Lupa password?</a>
            <label class="flex items-center gap-2 text-[13px] text-ink-2">
                <input type="checkbox" name="remember" class="size-4 accent-brand"> Ingat saya
            </label>
        </div>

        <button class="btn btn-primary mt-6 h-10 w-full">Masuk</button>

        <p class="mt-4 text-center text-[13px] text-muted">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand">Daftar</a>
        </p>
        <p class="mt-2 text-center text-xs text-muted">
            Tanpa akun pun bisa belanja. <a href="{{ route('track.create') }}" class="font-semibold text-brand">Lacak pesanan</a>
        </p>
    </form>
</main>
@endsection