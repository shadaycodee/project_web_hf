@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    @foreach([
        ['label' => 'Total Produk',    'value' => $stats['total_products'],    'icon' => 'fas fa-box',        'color' => 'bg-blue-500'],
        ['label' => 'Kategori',        'value' => $stats['total_categories'],  'icon' => 'fas fa-tags',       'color' => 'bg-green-500'],
        ['label' => 'Produk Unggulan','value' => $stats['featured_products'], 'icon' => 'fas fa-star',       'color' => 'bg-yellow-500'],
    ] as $card)
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-5">
        <div class="w-12 h-12 {{ $card['color'] }} rounded-xl flex items-center justify-center text-white shrink-0">
            <i class="{{ $card['icon'] }}"></i>
        </div>
        <div>
            <div class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</div>
            <div class="text-sm text-gray-500">{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Recent Products --}}
<div class="bg-white rounded-2xl shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Produk Terbaru</h3>
        <a href="{{ route('admin.products.index') }}" class="text-sm text-red-600 hover:underline">Lihat semua</a>
    </div>
    <div class="divide-y divide-gray-50">
        @forelse($recentProducts as $product)
        <div class="px-6 py-4 flex items-center gap-4">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                 class="w-12 h-12 rounded-lg object-cover bg-gray-100">
            <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-800 text-sm truncate">{{ $product->name }}</div>
                <div class="text-gray-400 text-xs">{{ $product->category->name ?? '-' }}</div>
            </div>
            @if($product->is_featured)
            <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full font-medium">Unggulan</span>
            @endif
            <a href="{{ route('admin.products.edit', $product) }}"
               class="text-xs text-gray-500 hover:text-red-600 transition">
                <i class="fas fa-pencil-alt"></i>
            </a>
        </div>
        @empty
        <div class="px-6 py-8 text-center text-gray-400 text-sm">Belum ada produk.</div>
        @endforelse
    </div>
</div>
@endsection