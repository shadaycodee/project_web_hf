@extends('layouts.admin')

@section('page-title', isset($product) ? 'Edit Produk' : 'Tambah Produk')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <a href="{{ route('admin.products.index') }}">Produk</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span>{{ isset($product) ? 'Edit' : 'Tambah' }}</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')

<form method="POST"
      action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start;">

        {{-- LEFT --}}
        <div style="display:flex;flex-direction:column;gap:20px;">

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-info-circle" style="color:#b91c1c;font-size:15px;"></i>
                        Informasi Produk
                    </div>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label class="form-label">Nama Produk <span>*</span></label>
                        <input type="text" name="name"
                               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               value="{{ old('name', $product->name ?? '') }}"
                               placeholder="Contoh: Pisau Pond Kertas A4">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kategori <span>*</span></label>
                        <select name="category_id"
                                class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description"
                                  class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                                  placeholder="Deskripsi singkat produk (opsional)...">{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number" name="sort_order" min="0"
                                   class="form-control {{ $errors->has('sort_order') ? 'is-invalid' : '' }}"
                                   value="{{ old('sort_order', $product->sort_order ?? 0) }}">
                            <div class="form-hint">Angka kecil tampil lebih dulu.</div>
                            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Produk Unggulan</label>
                            <label style="display:flex;align-items:center;gap:10px;margin-top:10px;cursor:pointer;">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1"
                                       {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                                       style="width:18px;height:18px;accent-color:#b91c1c;cursor:pointer;">
                                <span style="font-size:13px;color:#374151;">Tampilkan sebagai unggulan</span>
                            </label>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT --}}
        <div style="display:flex;flex-direction:column;gap:20px;">

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-image" style="color:#b91c1c;font-size:15px;"></i>
                        Foto Produk
                    </div>
                </div>
                <div class="card-body">

                    {{-- Preview --}}
                    <div id="image-preview-wrap" style="{{ !(isset($product) && $product->image) ? 'display:none;' : '' }}margin-bottom:14px;">
                        <img id="image-preview"
                             src="{{ isset($product) && $product->image ? Storage::url($product->image) : '' }}"
                             alt="Preview"
                             style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;">
                    </div>

                    <label for="image-input"
                           style="display:flex;flex-direction:column;align-items:center;gap:10px;border:2px dashed #e5e7eb;border-radius:10px;padding:24px;cursor:pointer;transition:border-color 0.15s;"
                           onmouseover="this.style.borderColor='#b91c1c'"
                           onmouseout="this.style.borderColor='#e5e7eb'">
                        <div style="width:44px;height:44px;background:#fee2e2;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#b91c1c;">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div style="text-align:center;">
                            <div style="font-size:13px;font-weight:600;color:#111827;">Klik untuk upload foto</div>
                            <div style="font-size:12px;color:#9ca3af;margin-top:2px;">JPG, PNG, WEBP — maks. 2MB</div>
                        </div>
                        <input type="file" id="image-input" name="image" accept="image/*"
                               style="display:none;" onchange="previewImage(this)">
                    </label>

                    @error('image')
                        <div class="invalid-feedback" style="display:block;margin-top:8px;">{{ $message }}</div>
                    @enderror

                    @if(isset($product) && $product->image)
                        <div class="form-hint" style="margin-top:8px;">
                            <i class="fas fa-info-circle"></i>
                            Biarkan kosong jika tidak ingin mengganti foto.
                        </div>
                    @endif

                </div>
            </div>

            <div class="card">
                <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <i class="fas fa-save"></i>
                        {{ isset($product) ? 'Simpan Perubahan' : 'Simpan Produk' }}
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary"
                       style="width:100%;justify-content:center;">
                        <i class="fas fa-times"></i> Batal
                    </a>

                    @if(isset($product))
                    <hr style="border:none;border-top:1px solid #f3f4f6;">
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;">
                            <i class="fas fa-trash"></i> Hapus Produk Ini
                        </button>
                    </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

</form>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').src = e.target.result;
            document.getElementById('image-preview-wrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush