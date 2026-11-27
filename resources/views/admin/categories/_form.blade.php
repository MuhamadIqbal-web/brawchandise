@php
    $editing = $category->exists;
    $hasImage = $editing && $category->image;
@endphp

<form action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      method="POST" enctype="multipart/form-data"
      class="mt-5 rounded-[20px] border border-line bg-white p-7 shadow-[0_4px_20px_rgba(15,37,115,.06)]">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="grid gap-8 lg:grid-cols-[1fr_340px]">
        <div class="flex flex-col gap-4">
            <div class="field">
                <label for="name">Nama kategori</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}"
                       class="input @error('name') input-error @enderror" @error('name') aria-invalid="true" @enderror>
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="sort_order">Urutan tampil</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}"
                       class="input @error('sort_order') input-error @enderror" @error('sort_order') aria-invalid="true" @enderror>
                <span class="font-normal text-muted">Angka kecil tampil lebih dulu.</span>
                @error('sort_order') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <div class="mb-1.5 text-xs font-semibold">Foto kategori <span class="font-normal text-muted">(opsional)</span></div>
            <label for="image"
                   class="flex min-h-[230px] cursor-pointer flex-col items-center justify-center gap-1.5 rounded-2xl border-2 border-dashed border-sky bg-surface p-4 text-center text-[13px] text-muted transition hover:border-brand hover:bg-soft">
                <img id="preview" alt="Pratinjau foto"
                     src="{{ $hasImage ? asset('storage/'.$category->image) : '' }}"
                     class="{{ $hasImage ? '' : 'hidden' }} mb-2 h-40 w-full rounded-xl object-cover">
                <span id="plus"
                      class="{{ $hasImage ? 'hidden' : 'flex' }} h-10 w-10 items-center justify-center rounded-full bg-brand text-xl text-white">+</span>
                <strong class="text-ink">{{ $hasImage ? 'Ganti foto kategori' : 'Pilih foto kategori' }}</strong>
                JPG atau PNG, maks. 2 MB
            </label>
            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png" class="sr-only">
            @error('image') <p class="error-text mt-1.5">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-6 flex gap-2.5">
        <button class="btn btn-primary">Simpan kategori</button>
        <a href="{{ route('admin.categories.index') }}" class="btn">Batal</a>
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