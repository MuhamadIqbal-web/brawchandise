@extends('layouts.store')
@section('title', 'Ubah Password')

@section('content')
<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> /
        <a href="{{ route('account.index') }}">Akun</a> /
        <span class="text-ink">Ubah password</span>
    </nav>

    <h1 class="mb-6 text-[28px] font-extrabold tracking-[-.03em] sm:text-[34px]">Ubah password<span class="text-brand">.</span></h1>

    <form action="{{ route('account.password.update') }}" method="POST"
          class="flex max-w-md flex-col gap-4 rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
        @csrf @method('PUT')

        <div class="field">
            <label for="current_password">Password saat ini</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                   class="input @error('current_password') input-error @enderror">
            @error('current_password') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password">Password baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password"
                   class="input @error('password') input-error @enderror">
            @error('password') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Ulangi password baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input">
        </div>

        <button class="btn btn-primary">Simpan password</button>
    </form>
</main>
@endsection