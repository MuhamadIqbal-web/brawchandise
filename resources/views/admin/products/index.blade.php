@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-[32px] font-extrabold tracking-[-.03em]">Produk</h1>
            <p class="mt-1 text-[13px] text-muted">Kelola katalog yang tampil di toko.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah produk</a>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-line bg-white">
        <table class="w-full border-collapse text-[13px]">
            <thead class="bg-tint text-left text-[11px] tracking-[.06em] text-muted">
                <tr>
                    <th class="px-4 py-2.5">PRODUK</th>
                    <th class="px-4 py-2.5">KATEGORI</th>
                    <th class="px-4 py-2.5">HARGA</th>
                    <th class="px-4 py-2.5">STOK</th>
                    <th class="px-4 py-2.5">STATUS</th>
                    <th class="px-4 py-2.5">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="transition hover:bg-[#F8FAFF]">
                        <td class="border-t border-line px-4 py-2.5">
                            <div class="flex items-center gap-3 font-semibold">
                                @if ($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt=""
                                         class="h-9 w-9 rounded-[10px] object-cover">
                                @else
                                    <span class="h-9 w-9 rounded-[10px] bg-[linear-gradient(135deg,#EEF2FF,#DCE5FF)]"></span>
                                @endif
                                {{ $product->name }}
                            </div>
                        </td>
                        <td class="border-t border-line px-4 py-2.5">{{ $product->category->name }}</td>
                        <td class="border-t border-line px-4 py-2.5"><b>Rp {{ number_format($product->price, 0, ',', '.') }}</b></td>
                        <td class="border-t border-line px-4 py-2.5">{{ $product->stock }}</td>
                        <td class="border-t border-line px-4 py-2.5">
                            @if (! $product->is_active)
                                <span class="pill bg-tint text-muted">Nonaktif</span>
                            @elseif ($product->stock > 0)
                                <span class="pill bg-soft text-brand">Aktif</span>
                            @else
                                <span class="pill bg-ink-2 text-white">Habis</span>
                            @endif
                        </td>
                        <td class="border-t border-line px-4 py-2.5">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm">Ubah</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm" aria-label="Hapus {{ $product->name }}">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="border-t border-line px-4 py-10 text-center text-muted">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="flex items-center justify-between border-t border-line px-4 py-3 text-xs text-muted">
            <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
            {{ $products->links() }}
        </div>
    </div>
@endsection