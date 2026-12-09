<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} | {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e9ece8;
            color: #26382d;
            padding: 20px;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        

        .website {
            max-width: 1160px;
            margin: auto;
            background: white;
            border-radius: 35px;
            border: 2px solid #dce2d9;
            padding: 0 25px 22px;
        }

        .navbar {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #e9ece8;
            padding: 0 12px;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 190px;
        }

        .brand-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #245c43;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-name {
            color: #245c43;
            font-size: 19px;
            font-weight: 800;
        }

        .brand-tagline {
            font-size: 7px;
            color: #6b796e;
            margin-top: 3px;
        }

        .nav-menu {
            display: flex;
            gap: 35px;
        }

        .nav-menu a {
            font-size: 11px;
            color: #52645a;
        }

        .nav-menu a.active {
            color: #245c43;
            font-weight: bold;
        }

        .nav-button {
            background: #245c43;
            color: white;
            border-radius: 6px;
            padding: 12px 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .breadcrumb {
            margin: 25px 12px;
            font-size: 11px;
            color: #758177;
        }

        .breadcrumb a {
            color: #367a58;
        }

        .detail-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 38px;
            margin: 0 12px 35px;
            align-items: start;
        }

        .product-image {
            background: #e9f3e8;
            border: 1px solid #e1e9df;
            border-radius: 15px;
            overflow: hidden;
            min-height: 350px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .product-image img {
            width: 100%;
            height: 390px;
            object-fit: cover;
            display: block;
        }

        .image-placeholder {
            font-size: 80px;
        }

        .product-detail {
            padding: 10px 5px;
        }

        .category-label {
            display: inline-block;
            background: #e6f0e4;
            color: #367a58;
            border-radius: 5px;
            padding: 8px 15px;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .product-detail h1 {
            color: #245c43;
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 13px;
        }

        .umkm-name {
            color: #738075;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .price-label {
            color: #778479;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .price {
            color: #245c43;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 23px;
        }

        .description-title {
            font-size: 15px;
            color: #35483a;
            margin-bottom: 9px;
        }

        .description {
            color: #6c796e;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 22px;
            white-space: pre-line;
        }

        .business-info {
            background: #f5f8f3;
            border: 1px solid #e1e9df;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .business-info h3 {
            color: #245c43;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .business-info p {
            font-size: 11px;
            color: #637166;
            line-height: 1.8;
        }

        .whatsapp-button {
            display: block;
            background: #245c43;
            color: white;
            text-align: center;
            padding: 15px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .whatsapp-button:hover {
            background: #367a58;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            font-size: 11px;
            color: #367a58;
            font-weight: bold;
        }

        .footer {
            min-height: 75px;
            background: #245c43;
            color: white;
            border-radius: 10px;
            padding: 18px 27px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .footer-brand {
            font-size: 15px;
            font-weight: bold;
        }

        .footer-info {
            font-size: 9px;
            color: #e3ebe4;
            margin-top: 7px;
        }

        .footer-links {
            display: flex;
            gap: 17px;
            font-size: 9px;
            color: #e3ebe4;
        }

        @media(max-width: 700px) {
            body {
                padding: 8px;
            }

            .browser {
                padding: 8px;
            }

            .website {
                padding: 0 12px 15px;
                border-radius: 25px;
            }

            .navbar {
                height: auto;
                padding: 16px 5px;
                flex-wrap: wrap;
            }

            .brand {
                min-width: auto;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                justify-content: space-around;
                gap: 8px;
            }

            .detail-container {
                grid-template-columns: 1fr;
                gap: 20px;
                margin: 0 4px 25px;
            }

            .product-image {
                min-height: 250px;
            }

            .product-image img {
                height: 280px;
            }

            .product-detail h1 {
                font-size: 25px;
            }

            .footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer-links {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<div class="browser">


    <main class="website">

        <!-- HEADER -->
        <header class="navbar">

            <a href="{{ route('public.home') }}" class="brand">
                <div class="brand-icon">✦</div>
                <div>
    <div class="brand-name">
        {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}
    </div>
    <div class="brand-tagline">PASAR PRODUK LOKAL</div>
</div>
            </a>

            
<nav class="nav-menu">
    <a href="{{ route('public.home') }}">Beranda</a>
    <a href="{{ route('public.katalog') }}" class="active">Kategori</a>
    <a href="{{ route('public.tentang') }}">Tentang</a>
    <a href="{{ route('public.kontak') }}">Kontak</a>
</nav>


            <a href="{{ route('public.katalog') }}" class="nav-button">
                Katalog Produk
            </a>

        </header>

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="{{ route('public.home') }}">Beranda</a>
            &nbsp; / &nbsp;
            <a href="{{ route('public.katalog') }}">Katalog Produk</a>
            &nbsp; / &nbsp;
            {{ $produk->nama_produk }}
        </div>

        <!-- DETAIL PRODUK -->
        <section class="detail-container">

            <div class="product-image">

                @if($produk->foto_produk)
                    <img
                        src="{{ asset('storage/' . $produk->foto_produk) }}"
                        alt="{{ $produk->nama_produk }}"
                    >
                @else
                    <div class="image-placeholder">🌿</div>
                @endif

            </div>

            <div class="product-detail">

                <div class="category-label">
                    {{ $produk->kategori->nama_kategori }}
                </div>

                <h1>{{ $produk->nama_produk }}</h1>

                <div class="umkm-name">
                    Diproduksi oleh
                    <strong>{{ $produk->umkm->nama_usaha }}</strong>
                </div>

                <div class="price-label">Harga Produk</div>

                <div class="price">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                <h3 class="description-title">Deskripsi Produk</h3>

                <div class="description">
                    {{ $produk->deskripsi_lengkap ?: ($produk->deskripsi_singkat ?: 'Belum ada deskripsi produk.') }}
                </div>

                <div class="business-info">

                    <h3>Informasi UMKM</h3>

                    <p>
                        <strong>Nama Usaha:</strong>
                        {{ $produk->umkm->nama_usaha }}
                    </p>

                    <p>
                        <strong>Pemilik:</strong>
                        {{ $produk->umkm->nama_pemilik }}
                    </p>

                    <p>
                        <strong>Alamat:</strong>
                        {{ $produk->umkm->alamat }}
                    </p>

                    <p>
                        <strong>WhatsApp:</strong>
                        {{ $produk->umkm->no_whatsapp }}
                    </p>

                </div>

                @php
                    $nomorWa = preg_replace(
                        '/[^0-9]/',
                        '',
                        $produk->umkm->no_whatsapp
                    );

                    if (str_starts_with($nomorWa, '0')) {
                        $nomorWa = '62' . substr($nomorWa, 1);
                    }

                    $pesanWa = 'Halo, saya tertarik dengan produk '
                        . $produk->nama_produk
                        . '. Apakah produk ini masih tersedia?';

                    $linkWa = 'https://wa.me/' . $nomorWa
                        . '?text=' . urlencode($pesanWa);
                @endphp

                <a href="{{ $linkWa }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="whatsapp-button">
                    Pesan Produk via WhatsApp
                </a>

                <a href="{{ route('public.katalog') }}" class="back-link">
                    ← Kembali ke Katalog Produk
                </a>

            </div>

        </section>

        <!-- FOOTER -->
<footer class="footer">

    @php
        $nomorAdmin = preg_replace(
            '/\D+/',
            '',
            $informasiWebsite?->whatsapp_admin ?? ''
        );

        if (str_starts_with($nomorAdmin, '0')) {
            $nomorAdmin = '62' . substr($nomorAdmin, 1);
        }
    @endphp

    <div>
        <div class="footer-brand">
            {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}
        </div>

        <div class="footer-info">
            Produk lokal pilihan • Dukung UMKM desa
        </div>
    </div>

    <div class="footer-links">

        <a href="{{ route('public.tentang') }}">Tentang DesaMarket</a>

        @if($nomorAdmin)
            <a href="https://wa.me/{{ $nomorAdmin }}"
               target="_blank"
               rel="noopener noreferrer">
                Hubungi Admin
            </a>
        @endif

        <a href="{{ route('public.katalog') }}">
            Katalog Produk
        </a>

    </div>

</footer>

    </main>

</div>

</body>
</html>
