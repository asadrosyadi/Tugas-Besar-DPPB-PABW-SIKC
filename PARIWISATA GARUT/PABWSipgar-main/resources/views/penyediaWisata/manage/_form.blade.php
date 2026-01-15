@php
    $isEdit = isset($wisata);
@endphp

<form
    action="{{ $isEdit
        ? route('penyediaWisata.manage.update', $wisata)
        : route('penyediaWisata.manage.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">

        {{-- Nama Wisata --}}
        <div class="col-md-6">
            <label class="form-label fw-semibold">Nama Wisata</label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $wisata->name ?? '') }}"
                   required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Kategori --}}
        <div class="col-md-6">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="category"
                    class="form-select @error('category') is-invalid @enderror"
                    required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}"
                        {{ old('category', $wisata->category ?? '') == $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Lokasi --}}
        <div class="col-md-6">
            <label class="form-label fw-semibold">Lokasi</label>
            <input type="text"
                   name="location"
                   class="form-control"
                   value="{{ old('location', $wisata->location ?? '') }}">
        </div>

        {{-- Harga --}}
        <div class="col-md-6">
            <label class="form-label fw-semibold">Harga Tiket</label>
            <input type="number"
                   name="price"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price', $wisata->price ?? '') }}"
                   required>
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Kuota --}}
        <div class="col-md-4">
            <label class="form-label fw-semibold">Kuota</label>
            <input type="number"
                   name="quota"
                   class="form-control @error('quota') is-invalid @enderror"
                   value="{{ old('quota', $wisata->quota ?? '') }}"
                   required>
            @error('quota') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Status --}}
        <div class="col-md-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ old('is_active', $wisata->is_active ?? 1) == 1 ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ old('is_active', $wisata->is_active ?? 1) == 0 ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        {{-- Gambar --}}
        <div class="col-md-4">
            <label class="form-label fw-semibold">Gambar</label>
            <input type="file"
                   name="image"
                   class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Preview gambar (edit) --}}
        @if($isEdit && $wisata->image)
        <div class="col-12">
            <label class="form-label fw-semibold">Gambar Saat Ini</label><br>
            <img src="{{ $wisata->image_url ?? $wisata->image }}"
                 class="rounded border"
                 style="height:120px;object-fit:cover">
        </div>
        @endif

        {{-- Deskripsi --}}
        <div class="col-12">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description"
                      rows="4"
                      class="form-control">{{ old('description', $wisata->description ?? '') }}</textarea>
        </div>

    </div>

    {{-- ACTION --}}
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('penyediaWisata.manage.index') }}"
           class="btn btn-outline-secondary">
            Batal
        </a>

        <button type="submit" class="btn btn-primary">
            {{ $isEdit ? 'Update Wisata' : 'Simpan Wisata' }}
        </button>
    </div>

</form>
