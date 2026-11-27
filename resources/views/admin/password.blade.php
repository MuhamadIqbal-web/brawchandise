@extends('layouts.admin')
@section('title', 'Ubah Password')

@section('content')
<h1 class="mb-5 text-2xl font-extrabold tracking-[-.03em]">Ubah password</h1>

<form action="{{ route('admin.password.update') }}" method="POST"
      class="flex max-w-md flex-col gap-4 rounded-2xl border border-line bg-white p-6">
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
@endsection