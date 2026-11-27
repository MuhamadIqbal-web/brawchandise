@extends('layouts.store')
@section('title', 'Lupa Password')

@section('content')
<main class="wrap pb-12">
    <div class="mx-auto mt-8 max-w-md rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
        <h1 class="text-[26px] font-extrabold tracking-[-.03em]">Lupa password<span class="text-brand">?</span></h1>
        <p class="mt-1 text-[13px] text-muted">Masukkan email akunmu. Kami kirim tautan untuk membuat password baru.</p>

        <form action="{{ route('password.email') }}" method="POST" class="mt-5 flex flex-col gap-4">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email"
                       class="input @error('email') input-error @enderror">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <button class="btn btn-primary">Kirim tautan</button>
        </form>

        <p class="mt-4 text-center text-[13px] text-muted">
            Ingat password? <a class="font-semibold text-brand" href="{{ route('login') }}">Masuk</a>
        </p>
    </div>
</main>
@endsection