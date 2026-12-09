<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Kode Alat</label>
        <input type="text" name="code" value="{{ old('code', $inventory->code ?? '') }}"
               class="form-control @error('code') is-invalid @enderror">
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label class="form-label">Nama Alat</label>
        <input type="text" name="name" value="{{ old('name', $inventory->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $inventory->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Lokasi</label>
        <select name="location_id" class="form-select @error('location_id') is-invalid @enderror">
            <option value="">-- Pilih lokasi --</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}"
                    @selected(old('location_id', $inventory->location_id ?? '') == $location->id)>
                    {{ $location->name }}
                </option>
            @endforeach
        </select>
        @error('location_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jumlah Total</label>
        <input type="number" name="quantity" min="1" value="{{ old('quantity', $inventory->quantity ?? '') }}"
               class="form-control @error('quantity') is-invalid @enderror">
        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Kondisi</label>
        <select name="condition" class="form-select @error('condition') is-invalid @enderror">
            <option value="">-- Pilih kondisi --</option>
            @foreach (\App\Models\Inventory::CONDITIONS as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('condition', $inventory->condition ?? '') == $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $inventory->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('inventories.index') }}" class="btn btn-secondary">Batal</a>