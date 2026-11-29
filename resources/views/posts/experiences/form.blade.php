{{-- Form bersama untuk create dan edit pengalaman. --}}
@csrf
<div class="mb-3">
    <label for="position" class="form-label fw-bold">Posisi / Peran</label>
    <input type="text" id="position" name="position" value="{{ old('position', $experience?->position) }}" class="form-control @error('position') is-invalid @enderror">
    @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="company" class="form-label fw-bold">Organisasi / Tempat</label>
    <input type="text" id="company" name="company" value="{{ old('company', $experience?->company) }}" class="form-control @error('company') is-invalid @enderror">
    @error('company') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col mb-3">
        <label for="start_year" class="form-label fw-bold">Tahun Mulai</label>
        <input type="number" id="start_year" name="start_year" value="{{ old('start_year', $experience?->start_year) }}" class="form-control @error('start_year') is-invalid @enderror">
        @error('start_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col mb-3">
        <label for="end_year" class="form-label fw-bold">Tahun Selesai <span class="text-muted fw-normal">(kosong = sekarang)</span></label>
        <input type="number" id="end_year" name="end_year" value="{{ old('end_year', $experience?->end_year) }}" class="form-control @error('end_year') is-invalid @enderror">
        @error('end_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-bold">Deskripsi</label>
    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $experience?->description) }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('post.experiences.index') }}" class="btn btn-secondary">Batal</a>
</div>
