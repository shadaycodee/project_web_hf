@extends('layouts.admin')

@section('page-title', 'Manajemen Produk')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span>Produk</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
@endsection

@section('content')

{{-- STAT CARDS --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-card-label">
            <i class="fas fa-box-open" style="color:#b91c1c;"></i> Total Produk
        </div>
        <div class="stat-card-value">{{ $products->total() }}</div>
        <div class="stat-card-sub">di semua kategori</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">
            <i class="fas fa-layer-group" style="color:#b91c1c;"></i> Halaman Ini
        </div>
        <div class="stat-card-value">{{ $products->count() }}</div>
        <div class="stat-card-sub">produk ditampilkan</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">
            <i class="fas fa-file-alt" style="color:#b91c1c;"></i> Total Halaman
        </div>
        <div class="stat-card-value">{{ $products->lastPage() }}</div>
        <div class="stat-card-sub">halaman tersedia</div>
    </div>
</div>

{{-- PRODUCT TABLE --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">
            <i class="fas fa-box-open" style="color:#b91c1c;font-size:15px;"></i>
            Daftar Produk
            <span class="badge badge-red">{{ $products->total() }} produk</span>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah
        </a>
    </div>

    {{-- TABLE --}}
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:44px;">No</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th style="text-align:center;">Unggulan</th>
                    <th style="text-align:center;">Urutan</th>
                    <th>Ditambahkan</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td style="color:#9ca3af;font-size:12px;">
                        {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                     alt="{{ $product->name }}" class="img-thumb">
                            @else
                                <div class="img-thumb-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            <div style="font-weight:600;font-size:13px;color:#111827;">
                                {{ $product->name }}
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($product->category)
                            <span class="badge badge-red">{{ $product->category->name }}</span>
                        @else
                            <span class="badge badge-gray">—</span>
                        @endif
                    </td>
                    <td style="color:#6b7280;max-width:200px;font-size:12px;">
                        {{ $product->description ? Str::limit($product->description, 55) : '—' }}
                    </td>
                    <td style="text-align:center;">
                        @if($product->is_featured)
                            <span class="badge badge-green"><i class="fas fa-star" style="font-size:9px;"></i> Ya</span>
                        @else
                            <span style="color:#d1d5db;font-size:12px;">—</span>
                        @endif
                    </td>
                    <td style="text-align:center;color:#6b7280;font-size:13px;">
                        {{ $product->sort_order }}
                    </td>
                    <td style="color:#6b7280;white-space:nowrap;font-size:12px;">
                        {{ $product->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="btn btn-secondary btn-sm">
                                <i class="fas fa-pen"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Hapus produk \'{{ addslashes($product->name) }}\'?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                            <div class="empty-title">Belum ada produk</div>
                            <div class="empty-desc">Mulai tambahkan produk untuk ditampilkan di website.</div>
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Produk Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="table-footer">
        @if($products->total() > 0)
            <span>Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk</span>
        @else
            <span>0 produk ditemukan</span>
        @endif

        @if($products->hasPages())
        <div style="display:flex;gap:4px;">
            @if($products->onFirstPage())
                <button class="btn btn-secondary btn-sm" disabled style="opacity:0.4;cursor:not-allowed;">
                    <i class="fas fa-chevron-left"></i>
                </button>
            @else
                <a href="{{ $products->previousPageUrl() }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            @foreach($products->getUrlRange(max(1, $products->currentPage()-2), min($products->lastPage(), $products->currentPage()+2)) as $page => $url)
                <a href="{{ $url }}" class="btn btn-sm {{ $page == $products->currentPage() ? 'btn-primary' : 'btn-secondary' }}">
                    {{ $page }}
                </a>
            @endforeach

            @if($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <button class="btn btn-secondary btn-sm" disabled style="opacity:0.4;cursor:not-allowed;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            @endif
        </div>
        @endif
    </div>
</div>

@endsection