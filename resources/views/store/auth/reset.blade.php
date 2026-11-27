@extends('layouts.store')
@section('title', 'Atur Ulang Password')

@section('content')
<main class="wrap pb-12">
    <div class="mx-auto mt-8 max-w-md rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
        <h1 class="text-[26px] font-extrabold tracking-[-.03em]">Password baru<span class="text-brand">.</span></h1>

        <form action="{{ route('password.update') }}" method="POST" class="mt-5 flex flex-col gap-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email"
                       class="input @error('email') input-error @enderror">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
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

            <button class="btn btn-primary">Simpan password baru</button>
        </form>
    </div>
</main>
@endsection