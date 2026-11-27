@extends('layouts.admin')
@section('title', 'Ongkir')

@section('content')
<h1 class="mb-1 text-2xl font-extrabold tracking-[-.03em]">Ongkir per kota</h1>
<p class="mb-5 text-[13px] text-muted">Tarif flat per pesanan. Kota yang dinonaktifkan tidak muncul di checkout.</p>

<form action="{{ route('admin.shipping.store') }}" method="POST"
      class="mb-5 flex flex-wrap items-start gap-3 rounded-2xl border border-line bg-white p-4">
    @csrf
    <div class="field">
        <input name="city" value="{{ old('city') }}" placeholder="Nama kota" class="input @error('city') input-error @enderror">
        @error('city') <span class="error-text">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <input name="cost" type="number" min="0" value="{{ old('cost') }}" placeholder="Tarif (Rp)" class="input w-40 @error('cost') input-error @enderror">
        @error('cost') <span class="error-text">{{ $message }}</span> @enderror
    </div>
    <button class="btn btn-primary">Tambah kota</button>
</form>

<div class="overflow-x-auto rounded-2xl border border-line bg-white">
    <table class="w-full text-left text-[13px]">
        <thead class="bg-surface text-xs text-muted">
            <tr>
                <th class="px-4 py-2.5">Kota</th>
                <th class="px-4 py-2.5">Tarif (Rp)</th>
                <th class="px-4 py-2.5">Aktif</th>
                <th class="px-4 py-2.5"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rates as $rate)
                <tr>
                    <td class="border-t border-line px-4 py-2">
                        <form id="upd-{{ $rate->id }}" action="{{ route('admin.shipping.update', $rate) }}" method="POST">
                            @csrf @method('PUT')
                        </form>
                        <input form="upd-{{ $rate->id }}" name="city" value="{{ $rate->city }}" class="input">
                    </td>
                    <td class="border-t border-line px-4 py-2">
                        <input form="upd-{{ $rate->id }}" name="cost" type="number" min="0" value="{{ $rate->cost }}" class="input w-36">
                    </td>
                    <td class="border-t border-line px-4 py-2">
                        <input form="upd-{{ $rate->id }}" type="checkbox" name="is_active" value="1" @checked($rate->is_active)>
                    </td>
                    <td class="border-t border-line px-4 py-2">
                        <div class="flex gap-2">
                            <button form="upd-{{ $rate->id }}" class="btn btn-sm">Simpan</button>
                            <button form="del-{{ $rate->id }}" class="btn btn-sm"
                                    onclick="return confirm('Hapus {{ $rate->city }}?')">Hapus</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-muted">Belum ada kota.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@foreach ($rates as $rate)
    <form id="del-{{ $rate->id }}" action="{{ route('admin.shipping.destroy', $rate) }}" method="POST" class="hidden">
        @csrf @method('DELETE')
    </form>
@endforeach
@endsection