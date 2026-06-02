<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'PT HONGFENG ANUGERAH JAYA')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
@media (max-width: 768px) {
    .topbar-inner {
        padding: 8px 16px !important;
        align-items: flex-start !important;
        gap: 6px !important;
    }

    .navbar-inner {
        height: auto !important;
        padding: 12px 16px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 14px !important;
    }

    .navbar-menu {
        width: 100% !important;
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
    }

    .navbar-menu a {
        font-size: 13px !important;
    }

    .navbar-menu a:last-child {
        grid-column: span 2 !important;
        text-align: center !important;
        justify-content: center !important;
    }

    @media (max-width: 768px) {
    .hero-container {
        grid-template-columns: 1fr !important;
        gap: 30px !important;
        padding: 0 16px !important;
    }

    .hero-stats {
        width: 100% !important;
        grid-template-columns: 1fr 1fr !important;
    }

    .hero-stats div {
        padding: 18px 10px !important;
    }

    .hero-stats div div:first-of-type {
        font-size: 22px !important;
    }
}
    @media (max-width: 768px) {
    .produk-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 16px !important;
    }
}

@media (max-width: 480px) {
    .produk-grid {
        grid-template-columns: 1fr 1fr !important;
    }
}
}
</style>
    @stack('styles')
</head>
<body style="margin:0;font-family:'Inter',sans-serif;color:#1f2937;">

    {{-- TOP BAR --}}
    <div style="background:#b91c1c;color:white;font-size:13px;padding:8px 0;">
       <div class="topbar-inner" style="width:100%;box-sizing:border-box;padding:0 32px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <div>
                <i class="fas fa-phone" style="margin-right:6px;"></i>+62 821-2143-4822
                &nbsp;&nbsp;
                <i class="fas fa-envelope" style="margin-right:6px;"></i>hongfengczk@foxmail.com
            </div>
            <div>
                <a href="https://www.instagram.com/cvhongfenganugrahjaya" target="_blank" style="color:white;margin-right:10px;"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/6282121434822" target="_blank" style="color:white;"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <nav style="background:white;box-shadow:0 2px 8px rgba(0,0,0,0.08);position:sticky;top:0;z-index:100;">
        <div class="navbar-inner" style="width:100%;box-sizing:border-box;padding:0 32px;display:flex;justify-content:space-between;align-items:center;height:72px;gap:20px;flex-wrap:wrap;">
            <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
                <img src="{{ asset('images/logo.png') }}"  
                        alt="Logo Hongfeng"
                          style="width:70px;height:70px;object-fit:contain;display:flex;align-items:center;justify-content:center;">
                <div>
                    <div style="font-weight:700;color:#111;font-size:15px;">PT HONGFENG</div>
                    <div style="font-size:11px;color:#888;">ANUGERAH JAYA</div>
                </div>
            </a>
            <div class="navbar-menu" style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
                <a href="{{ route('home') }}" style="text-decoration:none;color:#374151;font-size:14px;font-weight:500;">Beranda</a>
                <a href="#produk" style="text-decoration:none;color:#374151;font-size:14px;font-weight:500;">Produk</a>
                <a href="#tentang" style="text-decoration:none;color:#374151;font-size:14px;font-weight:500;">Tentang Kami</a>
                <a href="#kontak" style="text-decoration:none;color:#374151;font-size:14px;font-weight:500;">Kontak</a>
                <a href="https://wa.me/6282121434822" target="_blank"
                   style="background:#b91c1c;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:600;">
                    <i class="fab fa-whatsapp" style="margin-right:6px;"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer style="background:#111827;color:#d1d5db;padding:60px 0 30px;" id="kontak">
        <div style="width:100%;box-sizing:border-box;padding:0 32px;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:40px;">
            <div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                    <img src="{{ asset('images/logo.png') }}" 
                    alt="Logo Hongfeng"
                    style="width:70px;height:70px;object-fit:contain;display:flex;align-items:center;justify-content:center;">
                    <div>
                        <div style="color:white;font-weight:700;font-size:14px;">PT HONGFENG</div>
                        <div style="font-size:11px;color:#6b7280;">ANUGERAH JAYA</div>
                    </div>
                </div>
                <p style="font-size:13px;color:#9ca3af;line-height:1.7;">Produsen cetakan pisau pond laser terpercaya di Semarang sejak 2022.</p>
            </div>
            <div>
                <h4 style="color:white;font-weight:600;margin-bottom:16px;font-size:14px;">Kontak</h4>
                <ul style="list-style:none;padding:0;margin:0;font-size:13px;line-height:2.2;">
                    <li><i class="fas fa-map-marker-alt" style="color:#ef4444;margin-right:8px;"></i>Kawasan Industri Terboyo Blok M No 70, Semarang</li>
                    <li><i class="fas fa-phone" style="color:#ef4444;margin-right:8px;"></i>+62 821-2143-4822 (Mr. Chen)</li>
                    <li><i class="fas fa-phone" style="color:#ef4444;margin-right:8px;"></i>+62 895-3659-00603 (Aswin)</li>
                    <li><i class="fas fa-phone" style="color:#ef4444;margin-right:8px;"></i>+62 896-9919-8884 (Azizah)</li>
                    <li><i class="fas fa-envelope" style="color:#ef4444;margin-right:8px;"></i>hongfengczk@foxmail.com</li>
                </ul>
            </div>
            <div>
                <h4 style="color:white;font-weight:600;margin-bottom:16px;font-size:14px;">Lokasi Kami</h4>
                <div style="border-radius:10px;overflow:hidden;height:140px;">
                    <iframe src="https://maps.google.com/maps?q=kawasan+industri+terboyo+blok+m+semarang&t=m&z=14&output=embed&iwloc=near"
                        width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </div>
        <div style="max-width:1200px;margin:30px auto 0;padding:20px 16px 0;border-top:1px solid #374151;text-align:center;font-size:12px;color:#6b7280;">
            © {{ date('Y') }} PT Hongfeng Anugerah Jaya. All rights reserved.
        </div>
    </footer>

    {{-- WhatsApp Float --}}
    <a href="https://wa.me/6282121434822" target="_blank"
       style="position:fixed;bottom:24px;right:24px;background:#25d366;color:white;width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;box-shadow:0 4px 12px rgba(0,0,0,0.2);z-index:999;text-decoration:none;">
        <i class="fab fa-whatsapp"></i>
    </a>

    @stack('scripts')
</body>
</html>