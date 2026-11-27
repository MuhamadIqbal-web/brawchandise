@extends('layouts.store')
@section('title', 'Daftar')

@section('content')
<main class="wrap flex justify-center py-12">
    <form action="{{ route('register.submit') }}" method="POST"
          class="w-full max-w-md rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
        @csrf
        <span class="eyebrow">AKUN BARU</span>
        <h1 class="mt-2 text-[32px] font-extrabold tracking-[-.03em]">Daftar.</h1>
        @if (str_contains((string) session('url.intended'), '/checkout'))
    <div class="mt-4 rounded-xl border border-sky bg-soft px-3.5 py-2.5 text-[13px] font-semibold text-brand">
        Masuk atau daftar dulu untuk melanjutkan checkout. Keranjangmu tetap tersimpan.
    </div>
@endif
        <p class="mt-1 text-[13px] text-muted">Simpan riwayat pesanan dan isi data checkout otomatis.</p>

        <div class="mt-6 flex flex-col gap-4">
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required autofocus
                       class="input @error('name') input-error @enderror">
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="input @error('email') input-error @enderror">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="phone">Nomor WhatsApp</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="081234567890" required
                       class="input @error('phone') input-error @enderror">
                @error('phone') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required
                       class="input @error('password') input-error @enderror">
                <span class="font-normal text-muted">Minimal 8 karakter.</span>
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="input">
            </div>
        </div>

        <button class="btn btn-primary mt-6 h-10 w-full">Buat akun</button>

        <p class="mt-4 text-center text-[13px] text-muted">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand">Masuk</a>
        </p>
    </form>
</main>
@endsection