<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Brawchandise</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 font-sans text-ink antialiased">
    <form action="{{ route('admin.login.submit') }}" method="POST"
          class="w-full max-w-sm rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
        @csrf
        <div class="text-lg font-extrabold tracking-tight text-brand">Brawchandise</div>
        <h1 class="mt-4 text-[28px] font-extrabold leading-tight tracking-[-.03em]">Masuk admin.</h1>
        <p class="mt-1 text-[13px] text-muted">Kelola katalog dan pesanan toko.</p>

        <div class="mt-6 flex flex-col gap-4">
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="input @error('email') input-error @enderror"
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required class="input">
            </div>

            <label class="flex items-center gap-2 text-[13px] text-ink-2">
                <input type="checkbox" name="remember" class="size-4 accent-brand"> Ingat saya
            </label>
        </div>

        <button class="btn btn-primary mt-6 h-10 w-full">Masuk</button>
    </form>
</body>
</html>