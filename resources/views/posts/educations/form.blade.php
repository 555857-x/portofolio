{{-- Form bersama untuk create dan edit pendidikan. --}}
@csrf
<div class="mb-3">
    <label for="institution" class="form-label fw-bold">Institusi</label>
    <input type="text" id="institution" name="institution" value="{{ old('institution', $education?->institution) }}" class="form-control @error('institution') is-invalid @enderror">
    @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="major" class="form-label fw-bold">Jurusan / Program Studi</label>
    <input type="text" id="major" name="major" value="{{ old('major', $education?->major) }}" class="form-control @error('major') is-invalid @enderror">
    @error('major') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col mb-3">
        <label for="start_year" class="form-label fw-bold">Tahun Mulai</label>
        <input type="number" id="start_year" name="start_year" value="{{ old('start_year', $education?->start_year) }}" class="form-control @error('start_year') is-invalid @enderror">
        @error('start_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col mb-3">
        <label for="end_year" class="form-label fw-bold">Tahun Lulus <span class="text-muted fw-normal">(kosong = sekarang)</span></label>
        <input type="number" id="end_year" name="end_year" value="{{ old('end_year', $education?->end_year) }}" class="form-control @error('end_year') is-invalid @enderror">
        @error('end_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('post.educations.index') }}" class="btn btn-secondary">Batal</a>
</div>
