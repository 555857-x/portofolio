{{-- Form bersama untuk create dan edit kategori. Slug dibuat otomatis dari nama di controller. --}}
@csrf
<div class="mb-3">
    <label for="name" class="form-label fw-bold">Nama Kategori</label>
    <input type="text" id="name" name="name" value="{{ old('name', $category?->name) }}" class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('post.categories.index') }}" class="btn btn-secondary">Batal</a>
</div>
