@extends('layouts.admin')
@section('title', 'Pelanggan')

@section('content')
    <h1 class="text-[32px] font-extrabold tracking-[-.03em]">Pelanggan</h1>
    <p class="mt-1 text-[13px] text-muted">Akun pembeli terdaftar beserta riwayat belanjanya. Pembeli tanpa akun hanya tampil di menu Pesanan.</p>

    <form action="{{ route('admin.customers.index') }}" method="GET" class="mt-5 flex items-end gap-3">
        <div class="field w-72">
            <label for="q">Cari</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Nama, email, atau WhatsApp" class="input">
        </div>
        <button class="btn btn-primary">Cari</button>
        @if ($q !== '') <a href="{{ route('admin.customers.index') }}" class="btn">Reset</a> @endif
    </form>

    <div class="mt-4 overflow-hidden rounded-2xl border border-line bg-white">
        <table class="w-full border-collapse text-[13px]">
            <thead class="bg-tint text-left text-[11px] tracking-[.06em] text-muted">
                <tr>
                    <th class="px-4 py-2.5">PELANGGAN</th>
                    <th class="px-4 py-2.5">WHATSAPP</th>
                    <th class="px-4 py-2.5">PESANAN</th>
                    <th class="px-4 py-2.5">TOTAL BELANJA</th>
                    <th class="px-4 py-2.5">PESANAN TERAKHIR</th>
                    <th class="px-4 py-2.5">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr class="transition hover:bg-[#F8FAFF]">
                        <td class="border-t border-line px-4 py-2.5">
                            <div class="font-semibold">{{ $customer->name }}</div>
                            <div class="text-xs text-muted">{{ $customer->email }}</div>
                        </td>
                        <td class="border-t border-line px-4 py-2.5">{{ $customer->phone ?? '—' }}</td>
                        <td class="border-t border-line px-4 py-2.5">{{ $customer->orders_count }}</td>
                        <td class="border-t border-line px-4 py-2.5"><b>Rp {{ number_format($customer->spent ?? 0, 0, ',', '.') }}</b></td>
                        <td class="border-t border-line px-4 py-2.5 text-muted">
                            {{ $customer->orders_max_created_at ? \Illuminate\Support\Carbon::parse($customer->orders_max_created_at)->translatedFormat('d M Y') : '—' }}
                        </td>
                        <td class="border-t border-line px-4 py-2.5">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm">Riwayat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="border-t border-line px-4 py-10 text-center text-muted">Belum ada pelanggan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="flex items-center justify-between border-t border-line px-4 py-3 text-xs text-muted">
            <span>Halaman {{ $customers->currentPage() }} dari {{ $customers->lastPage() }}</span>
            {{ $customers->links() }}
        </div>
    </div>
@endsection