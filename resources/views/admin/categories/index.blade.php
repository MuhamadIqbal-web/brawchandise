@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-[32px] font-extrabold tracking-[-.03em]">Kategori</h1>
            <p class="mt-1 text-[13px] text-muted">Kelompok produk yang tampil di beranda dan katalog.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah kategori</a>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-line bg-white">
        <table class="w-full border-collapse text-[13px]">
            <thead class="bg-tint text-left text-[11px] tracking-[.06em] text-muted">
                <tr>
                    <th class="px-4 py-2.5">URUTAN</th>
                    <th class="px-4 py-2.5">KATEGORI</th>
                    <th class="px-4 py-2.5">PRODUK</th>
                    <th class="px-4 py-2.5">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="transition hover:bg-[#F8FAFF]">
                        <td class="border-t border-line px-4 py-2.5">{{ $category->sort_order }}</td>
                        <td class="border-t border-line px-4 py-2.5">
                            <div class="flex items-center gap-3 font-semibold">
                                @if ($category->image)
                                    <img src="{{ asset('storage/'.$category->image) }}" alt=""
                                         class="h-9 w-9 rounded-[10px] object-cover">
                                @else
                                    <span class="h-9 w-9 rounded-[10px] bg-[linear-gradient(135deg,#EEF2FF,#DCE5FF)]"></span>
                                @endif
                                {{ $category->name }}
                            </div>
                        </td>
                        <td class="border-t border-line px-4 py-2.5">{{ $category->products_count }}</td>
                        <td class="border-t border-line px-4 py-2.5">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm">Ubah</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm" aria-label="Hapus {{ $category->name }}">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="border-t border-line px-4 py-10 text-center text-muted">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection