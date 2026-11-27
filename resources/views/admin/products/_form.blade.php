@php
    $editing = $product->exists;
    $hasImage = $editing && $product->image;
    $selectedSizes = old('sizes', $product->sizes ?? []);
@endphp

<form action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data"
      class="mt-5 rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="grid gap-8 lg:grid-cols-[1fr_340px]">
        {{-- Kolom kiri: data produk --}}
        <div class="flex flex-col gap-4">
            <div class="field">
                <label for="name">Nama produk</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}"
                       class="input @error('name') input-error @enderror" @error('name') aria-invalid="true" @enderror>
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="input @error('category_id') input-error @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}"
                           class="input @error('price') input-error @enderror" @error('price') aria-invalid="true" @enderror>
                    @error('price') <span class="error-text">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="stock">Stok</label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                           class="input @error('stock') input-error @enderror" @error('stock') aria-invalid="true" @enderror>
                    @error('stock') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field">
                <span>Ukuran tersedia <span class="font-normal text-muted">(opsional, untuk pakaian)</span></span>
                <div class="flex gap-2">
                    @foreach (['S', 'M', 'L', 'XL'] as $size)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="sizes[]" value="{{ $size }}" class="peer sr-only"
                                   @checked(in_array($size, $selectedSizes))>
                            <span class="inline-flex h-[34px] min-w-11 items-center justify-center rounded-full border border-field bg-white px-3.5 text-[13px] font-semibold transition hover:border-brand peer-checked:border-brand peer-checked:bg-brand-light peer-checked:text-brand peer-focus-visible:ring-[3px] peer-focus-visible:ring-mist">
                                {{ $size }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('sizes.*') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="6"
                          placeholder="Bahan, ukuran, perawatan..."
                          class="input h-auto resize-y py-2.5">{{ old('description', $product->description) }}</textarea>
                @error('description') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Kolom kanan: foto & visibilitas --}}
        <div>
            <div class="mb-1.5 text-xs font-semibold">Foto produk</div>
            <label for="image"
                   class="flex min-h-[230px] cursor-pointer flex-col items-center justify-center gap-1.5 rounded-2xl border-2 border-dashed border-sky bg-surface p-4 text-center text-[13px] text-muted transition hover:border-brand hover:bg-soft">
                <img id="preview" alt="Pratinjau foto"
                     src="{{ $hasImage ? asset('storage/'.$product->image) : '' }}"
                     class="{{ $hasImage ? '' : 'hidden' }} mb-2 h-40 w-full rounded-xl object-cover">
                <span id="plus"
                      class="{{ $hasImage ? 'hidden' : 'flex' }} h-10 w-10 items-center justify-center rounded-full bg-brand text-xl text-white">+</span>
                <strong class="text-ink">{{ $hasImage ? 'Ganti foto produk' : 'Pilih foto produk' }}</strong>
                JPG atau PNG, maks. 2 MB
            </label>
            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png" class="sr-only">
            @error('image') <p class="error-text mt-1.5">{{ $message }}</p> @enderror

            <label class="mt-3.5 flex cursor-pointer items-start gap-2.5 rounded-xl bg-soft px-3.5 py-3 text-[13px]">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="mt-0.5 size-[18px] accent-brand"
                       @checked((bool) old('is_active', $product->is_active))>
                <span><strong>Tampilkan di katalog</strong><br>
                    <span class="text-muted">Matikan untuk menyimpan tanpa menampilkannya.</span></span>
            </label>

            <label class="mt-3 flex cursor-pointer items-start gap-2.5 rounded-xl bg-soft px-3.5 py-3 text-[13px]">
                <input type="hidden" name="is_bestseller" value="0">
                <input type="checkbox" name="is_bestseller" value="1" class="mt-0.5 size-[18px] accent-brand"
                       @checked((bool) old('is_bestseller', $product->is_bestseller))>
                <span><strong>Tandai sebagai Terlaris</strong><br>
                    <span class="text-muted">Badge "Terlaris" tampil di halaman detail produk.</span></span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex gap-2.5">
        <button class="btn btn-primary">Simpan produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn">Batal</a>
    </div>
</form>

<script>
    document.getElementById('image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const img = document.getElementById('preview');
        const plus = document.getElementById('plus');
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        plus.classList.add('hidden');
        plus.classList.remove('flex');
    });
</script>