@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            @include('admin.products._form')

            {{-- Preview gambar saat ini --}}
            @if($product->image)
            <div>
                <p class="text-xs text-gray-500 mb-2">Foto saat ini:</p>
                <img src="{{ $product->image_url }}" alt="current"
                     class="h-28 w-28 object-cover rounded-xl border border-gray-200">
                <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti foto.</p>
            </div>
            @endif

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2.5 rounded-xl transition text-sm">
                    <i class="fas fa-save mr-1.5"></i> Perbarui Produk
                </button>
                <a href="{{ route('admin.products.index') }}" class="border border-gray-300 text-gray-600 hover:bg-gray-50 font-medium px-6 py-2.5 rounded-xl transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection