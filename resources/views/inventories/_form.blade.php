<div class="row">
    <div class="col-md-4 mb-3">
        <label for="code" class="form-label required">Kode Alat</label>
        <input type="text" id="code" name="code" value="{{ old('code', $inventory->code ?? '') }}"
               class="form-control font-monospace @error('code') is-invalid @enderror"
               placeholder="Contoh: PC-001">
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label for="name" class="form-label required">Nama Alat</label>
        <input type="text" id="name" name="name" value="{{ old('name', $inventory->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Contoh: Komputer Desktop">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="category_id" class="form-label required">Kategori</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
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
        <label for="location_id" class="form-label required">Lokasi</label>
        <select id="location_id" name="location_id" class="form-select @error('location_id') is-invalid @enderror">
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
        <label for="quantity" class="form-label required">Jumlah Total</label>
        <input type="number" id="quantity" name="quantity" min="1"
               value="{{ old('quantity', $inventory->quantity ?? '') }}"
               class="form-control @error('quantity') is-invalid @enderror"
               placeholder="0">
        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="condition" class="form-label required">Kondisi</label>
        <select id="condition" name="condition" class="form-select @error('condition') is-invalid @enderror">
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
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Spesifikasi atau catatan tambahan (opsional)">{{ old('description', $inventory->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>


<div class="mb-3">
    <label for="photo" class="form-label">Foto Alat</label>
    <input type="file" id="photo" name="photo"
           class="form-control @error('photo') is-invalid @enderror"
           accept=".jpg,.jpeg,.png,.webp">

    <div class="form-text">
        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
    </div>

    @error('photo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if (isset($inventory) && $inventory->photo)
        <div class="mt-3">
            <p class="mb-2">Foto saat ini:</p>
            <img src="{{ asset('storage/' . $inventory->photo) }}"
                 alt="Foto {{ $inventory->name }}"
                 class="img-thumbnail"
                 style="max-width: 200px; max-height: 150px; object-fit: contain;">

            <p class="form-text mt-1">
                Pilih foto baru jika ingin mengganti foto saat ini.
            </p>
        </div>
    @endif
</div>


<div class="form-actions">
    <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Simpan
    </button>
</div>