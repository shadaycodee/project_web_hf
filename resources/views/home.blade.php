@extends('layouts.app')

@section('title', 'PT Hongfeng Anugerah Jaya — Cetakan Pisau Pond Laser')

@section('content')

{{-- HERO --}}
<section style="background:linear-gradient(#BF1F23,#112B52,#184E7A);color:white;padding:80px 0;min-height:85vh;display:flex;align-items:center;">
    <div class="hero-container" style="max-width:1200px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">
        <div>
            <span style="display:inline-block;background:rgba(17,43,82,1);border:1px solid rgba(232,232,232,1);color:#E8E8E8;font-size:11px;font-weight:600;padding:6px 14px;border-radius:20px;margin-bottom:24px;letter-spacing:1px;text-transform:uppercase;">
                Laser Die Cutting Specialist
            </span>
            <h1 style="font-size:52px;font-weight:800;line-height:1.15;margin:0 0 24px;">
                PT HONGFENG<br>
                <span style="color:#D07628;">ANUGERAH JAYA</span>
            </h1>
            <p style="color:#d1d5db;font-size:17px;line-height:1.7;margin:0 0 32px;max-width:480px;">
                Produsen cetakan pisau pond laser terpercaya di Semarang. Pengerjaan presisi, pengiriman dalam <strong style="color:white;">24 jam</strong>.
            </p>
            <div style="display:flex;gap:14px;flex-wrap:wrap;">
                <a href="https://wa.me/6282121434822" target="_blank"
                   style="background:#b91c1c;color:white;padding:14px 28px;border-radius:12px;text-decoration:none;font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;">
                    <i class="fab fa-whatsapp"></i> Konsultasi Gratis
                </a>
                <a href="#produk"
                   style="border:1px solid rgba(255,255,255,0.3);color:white;padding:14px 28px;border-radius:12px;text-decoration:none;font-size:14px;font-weight:600;">
                    Lihat Produk
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="hero-stats" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            @foreach ([
                ['icon' => 'fas fa-award', 'value' => '2022', 'label' => 'Berdiri Sejak'],
                ['icon' => 'fas fa-clock', 'value' => '24 Jam', 'label' => 'Waktu Pengerjaan'],
                ['icon' => 'fas fa-cogs', 'value' => '10+', 'label' => 'Jenis Pisau Pond'],
                ['icon' => 'fas fa-smile', 'value' => '100%', 'label' => 'Kepuasan Klien'],
            ] as $stat)
            <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:24px;text-align:center;">
                <i class="{{ $stat['icon'] }}" style="color:#f87171;font-size:24px;margin-bottom:12px;display:block;"></i>
                <div style="font-size:28px;font-weight:700;color:white;">{{ $stat['value'] }}</div>
                <div style="color:#9ca3af;font-size:13px;margin-top:4px;">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PRODUK --}}
<section id="produk" style="padding:80px 0;background:#f9fafb;">
    <div style="max-width:1200px;margin:0 auto;padding:0 24px;">
        <div style="text-align:center;margin-bottom:56px;">
            <span style="color:#b91c1c;font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Portofolio</span>
            <h2 style="font-size:36px;font-weight:700;color:#111827;margin:8px 0 16px;">Produk Kami</h2>
            <p style="color:#6b7280;max-width:480px;margin:0 auto;font-size:15px;line-height:1.7;">
                Kami menerima pesanan berbagai macam cetakan pisau laser sesuai kebutuhan produksi Anda.
            </p>
        </div>

        @forelse($categories as $category)
        <div style="margin-bottom:56px;">
            <h3 style="font-size:18px;font-weight:700;color:#111827;margin:0 0 24px;display:flex;align-items:center;gap:12px;">
                <span style="width:4px;height:24px;background:#b91c1c;border-radius:2px;display:inline-block;"></span>
                {{ $category->name }}
            </h3>
            <div class="produk-grid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;">
                @foreach($category->products as $product)
                <div style="background:#112B52;border-radius:16px;box-shadow:0 1px 4px rgba(0,0,0,0.08);overflow:hidden;transition:box-shadow 0.2s;"
                     onmouseover="this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)'"
                     onmouseout="this.style.boxShadow='0 1px 4px rgba(0,0,0,0.08)'">
                    <div style="aspect-ratio:1;overflow:hidden;background:#f3f4f6;">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div style="padding:16px;">
                        <h4 style="font-weight:600;color:#E8E8E8;font-size:14px;margin:0 0 4px;">{{ $product->name }}</h4>
                        @if($product->description)
                        <p style="color:#9ca3af;font-size:12px;margin:0 0 10px;line-height:1.5;">{{ Str::limit($product->description, 60) }}</p>
                        @endif
                        <a href="https://wa.me/6282121434822?text=Halo,%20saya%20ingin%20tanya%20tentang%20{{ urlencode($product->name) }}"
                           target="_blank"
                           style="font-size:12px;color:#E8E8E8;font-weight:500;text-decoration:none;">
                            <i class="fab fa-whatsapp" style="margin-right:4px;"></i>Tanya Harga
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <p style="text-align:center;color:#9ca3af;">Belum ada produk tersedia.</p>
        @endforelse
    </div>
</section>

{{-- TENTANG --}}
<section id="tentang" style="padding:80px 0;background:white;">
    <div style="max-width:1200px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;">
        <div>
            <span style="color:#b91c1c;font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Tentang Kami</span>
            <h2 style="font-size:34px;font-weight:700;color:#111827;margin:8px 0 24px;">Pengalaman & Kepercayaan</h2>
            <p style="color:#4b5563;line-height:1.8;margin:0 0 16px;font-size:15px;">
                PT Hongfeng Anugerah Jaya berdiri pada September 2022 di Semarang, Jawa Tengah. Kami menjadi pelopor solusi pemotongan cetakan menggunakan teknologi laser cutting di Semarang.
            </p>
            <p style="color:#4b5563;line-height:1.8;margin:0 0 28px;font-size:15px;">
                Dilengkapi dengan peralatan canggih seperti mesin laser cutting dan mesin pembengkok otomatis, kami mampu menyelesaikan produksi dan pengiriman dalam <strong>24 jam</strong>.
            </p>
            <ul style="list-style:none;padding:0;margin:0;">
                @foreach([
                    'Perancang komputer berpengalaman',
                    'Insinyur pemotongan laser profesional',
                    'Teknisi pemasangan pisau terlatih',
                    'Peralatan laser cutting generasi terkini',
                ] as $item)
                <li style="display:flex;align-items:center;gap:12px;color:#374151;font-size:14px;margin-bottom:12px;">
                    <span style="width:20px;height:20px;background:#fee2e2;color:#b91c1c;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:10px;">
                        <i class="fas fa-check"></i>
                    </span>
                    {{ $item }}
                </li>
                @endforeach
            </ul>
        </div>

        <div class="grid grid-cols-2 gap-5">
            @foreach([
                ['icon' => 'fas fa-medal', 'title' => 'Kualitas Bahan', 'desc' => 'Material premium untuk hasil terbaik'],
                ['icon' => 'fas fa-headset', 'title' => 'Respon Cepat', 'desc' => 'Siap melayani konsultasi Anda'],
                ['icon' => 'fas fa-shipping-fast', 'title' => 'Tepat Waktu', 'desc' => 'Pengiriman sesuai deadline'],
                ['icon' => 'fas fa-thumbs-up', 'title' => 'Sesuai Ekspektasi', 'desc' => 'Custom sesuai kebutuhan Anda'],
            ] as $feat)
            <div class="bg-gray-50 hover:bg-red-50 border border-gray-100 hover:border-red-200 rounded-2xl p-6 transition">
                <i class="{{ $feat['icon'] }} text-red-600 text-2xl mb-3"></i>
                <h4 class="font-semibold text-gray-800 text-sm mb-1">{{ $feat['title'] }}</h4>
                <p class="text-gray-400 text-xs">{{ $feat['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section style="background:#b91c1c;padding:64px 0;">
    <div style="max-width:700px;margin:0 auto;padding:0 24px;text-align:center;color:white;">
        <h2 style="font-size:32px;font-weight:700;margin:0 0 16px;">Siap Memesan Cetakan Pisau?</h2>
        <p style="color:#fecaca;margin:0 0 32px;font-size:15px;line-height:1.7;">
            Hubungi tim kami sekarang dan dapatkan konsultasi gratis serta penawaran terbaik.
        </p>
        <div style="display:flex;justify-content:center;gap:14px;flex-wrap:wrap;">
            <a href="https://wa.me/62895365900603" target="_blank"
               style="background:white;color:#b91c1c;font-weight:700;padding:12px 24px;border-radius:12px;text-decoration:none;font-size:14px;">
                <i class="fab fa-whatsapp" style="margin-right:6px;"></i>Chat Aswin
            </a>
            <a href="https://wa.me/6289699198884" target="_blank"
               style="background:white;color:#b91c1c;font-weight:700;padding:12px 24px;border-radius:12px;text-decoration:none;font-size:14px;">
                <i class="fab fa-whatsapp" style="margin-right:6px;"></i>Chat Azizah
            </a>
            <a href="https://wa.me/6282121434822" target="_blank"
               style="background:white;color:#b91c1c;font-weight:700;padding:12px 24px;border-radius:12px;text-decoration:none;font-size:14px;">
                <i class="fab fa-whatsapp" style="margin-right:6px;"></i>Chat Mr. Chen
            </a>
        </div>
    </div>
</section>

@endsection