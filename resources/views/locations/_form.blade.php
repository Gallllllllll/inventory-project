<div class="mb-3">
    <label class="form-label">Nama Lokasi</label>
    <input type="text" name="name" value="{{ old('name', $location->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $location->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('locations.index') }}" class="btn btn-secondary">Batal</a>