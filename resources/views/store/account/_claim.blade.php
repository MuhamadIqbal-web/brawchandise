<form action="{{ route('account.claim') }}" method="POST"
      class="rounded-2xl border border-line bg-white p-4 sm:p-5">
    @csrf
    <h3 class="font-extrabold">Tambahkan pesanan ke akunmu</h3>
    <p class="mt-1 text-[13px] text-muted">
        Pernah belanja sebelum punya akun? Masukkan data pesanan itu agar tampil di riwayatmu.
    </p>

    <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-start">
        @if (! empty($invoice))
            <input type="hidden" name="invoice_number" value="{{ $invoice }}">
        @else
            <input name="invoice_number" value="{{ old('invoice_number') }}" placeholder="Nomor invoice (BRW-...)"
                   class="input w-full uppercase sm:w-60">
        @endif

        <input name="customer_phone" value="{{ old('customer_phone') }}" placeholder="WhatsApp saat checkout"
               class="input w-full sm:w-56">

        <button class="btn btn-primary w-full sm:w-auto">Tambahkan</button>
    </div>

    @if ($errors->claim->any())
        <span class="error-text mt-2 block">{{ $errors->claim->first() }}</span>
    @endif
</form>