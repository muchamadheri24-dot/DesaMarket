<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $informasiWebsite?->nama_website ?? 'DesaMarket' }} | Pasar Produk Lokal</title>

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
            min-height: 570px;
            margin: 0 auto;
            background: #fff;
            border-radius: 45px;
            border: 2px solid #dce2d9;
            box-shadow: 0 2px 4px rgba(0,0,0,.13);
            padding: 0 25px 20px;
        }

        /* HEADER */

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
            justify-content: center;
            align-items: center;
            font-size: 17px;
            box-shadow: 0 2px 4px #c5d2c8;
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
            letter-spacing: .4px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 48px;
        }

        .nav-menu a {
            font-size: 11px;
            color: #52645a;
            padding: 29px 0 23px;
            position: relative;
        }

        .nav-menu a.active {
            color: #245c43;
            font-weight: bold;
        }

        .nav-menu a.active::after {
            content: "";
            height: 4px;
            background: #245c43;
            border-radius: 5px;
            position: absolute;
            bottom: 13px;
            left: 0;
            right: 0;
        }

        .nav-button {
            background: #245c43;
            color: white;
            border-radius: 6px;
            padding: 12px 23px;
            font-size: 10px;
            font-weight: bold;
            box-shadow: 0 2px 4px #b9c9be;
            white-space: nowrap;
        }

        /* HERO */

        .hero {
            min-height: 178px;
            margin: 16px 2px 0;
            padding: 24px 32px;
            background: #e9f3e8;
            border: 1px solid #e2eae0;
            border-radius: 23px;
            box-shadow: 0 2px 4px rgba(0,0,0,.18);
            display: flex;
            justify-content: space-between;
            align-items: center;
            overflow: hidden;
        }

        .hero-content {
            max-width: 520px;
        }

        .hero-label {
            display: inline-block;
            background: #d8e9d8;
            color: #245c43;
            padding: 7px 22px;
            border-radius: 5px;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 13px;
            box-shadow: 0 1px 3px #c2d1c3;
        }

        .hero h1 {
            color: #245c43;
            font-size: 29px;
            line-height: 1.18;
            margin-bottom: 8px;
        }

        .hero p {
            max-width: 370px;
            font-size: 10px;
            line-height: 1.6;
            color: #68776b;
        }

        .hero-art {
            width: 230px;
            height: 130px;
            position: relative;
            flex-shrink: 0;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 2px 3px rgba(0,0,0,.15);
        }

        .circle-plant {
            width: 112px;
            height: 112px;
            background: #d7e8d5;
            left: 25px;
            top: 12px;
            font-size: 38px;
        }

        .circle-basket {
            width: 75px;
            height: 75px;
            background: #f0dfc2;
            left: 112px;
            top: 43px;
            font-size: 32px;
        }

        .circle-small {
            width: 43px;
            height: 43px;
            background: #a9cba2;
            right: 4px;
            top: 5px;
        }

        /* SEARCH */

        .search-area {
            position: relative;
            margin: 16px 25px 0;
        }

        .search-tab {
            display: inline-block;
            background: #245c43;
            color: white;
            font-size: 9px;
            font-weight: bold;
            padding: 9px 27px;
            border-radius: 6px 6px 0 0;
            margin-left: 3px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            align-items: stretch;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            height: 43px;
            border: 1px solid #d8dfd8;
            border-radius: 7px;
            padding: 0 18px;
            font-size: 11px;
            color: #394b3f;
            outline: none;
            box-shadow: 0 2px 4px rgba(0,0,0,.18);
        }

        .search-form input:focus {
            border-color: #367a58;
        }

        .search-form button {
            width: 90px;
            border: none;
            background: #245c43;
            color: white;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 4px #c4cec5;
        }

        .search-form button:hover,
        .nav-button:hover {
            background: #367a58;
        }

        /* CATEGORY */

        .category-section {
            margin: 22px 14px 0;
        }

        .section-title {
            font-size: 16px;
            color: #2e4035;
            margin-bottom: 14px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 17px;
        }

        .category-card {
            min-height: 48px;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 9px;
            background: white;
            border: 1px solid #e0e5df;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,.17);
            transition: .2s;
        }

        .category-card:hover {
            transform: translateY(-3px);
            border-color: #b9cfba;
            background: #f8fbf7;
        }

        .category-icon {
            width: 29px;
            height: 29px;
            border-radius: 50%;
            background: #e8f1e6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            box-shadow: 0 1px 3px #cbd7cc;
            flex-shrink: 0;
        }

        .category-card strong {
            font-size: 9px;
            color: #35483a;
        }

        /* PRODUCTS */

        .product-section {
            margin: 20px 14px 0;
        }

        .product-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 13px;
        }

        .product-heading h2 {
            font-size: 15px;
            color: #2e4035;
        }

        .product-heading a {
            font-size: 10px;
            color: #367a58;
            font-weight: bold;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .product-card {
            border: 1px solid #e4e9e2;
            border-radius: 9px;
            overflow: hidden;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,.09);
        }

        .product-card img {
            display: block;
            width: 100%;
            height: 135px;
            object-fit: cover;
        }

        .product-info {
            padding: 12px;
        }

        .product-category {
            font-size: 9px;
            color: #367a58;
            font-weight: bold;
        }

        .product-info h3 {
            color: #245c43;
            font-size: 12px;
            margin: 7px 0;
        }

        .product-umkm {
            color: #7b887e;
            font-size: 9px;
            margin-bottom: 9px;
        }

        .product-price {
            color: #245c43;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .detail-button {
            display: block;
            border: 1px solid #245c43;
            border-radius: 5px;
            padding: 8px;
            text-align: center;
            color: #245c43;
            font-size: 10px;
            font-weight: bold;
        }

        .detail-button:hover {
            color: white;
            background: #245c43;
        }

        .empty-product {
            grid-column: 1 / -1;
            color: #718075;
            font-size: 11px;
            padding: 15px 0;
        }


/* TENTANG DESAMARKET */

.about-section {
    margin: 25px 14px 0;
    padding: 24px 25px;
    background: #f5f7f1;
    border: 1px solid #e0e8df;
    border-radius: 12px;
    scroll-margin-top: 90px;
}

.about-section h2 {
    color: #245c43;
    font-size: 16px;
    margin-bottom: 12px;
}

.about-section p {
    color: #68776b;
    font-size: 11px;
    line-height: 1.8;
}

html {
    scroll-behavior: smooth;
}

#kategori,
#tentang,
#kontak {
    scroll-margin-top: 90px;
}


        /* FOOTER */

        .footer {
            min-height: 75px;
            background: #245c43;
            color: white;
            border-radius: 10px;
            margin-top: 22px;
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

        .footer-tagline {
            font-size: 9px;
            color: #e0e9e1;
        }

        .footer-links {
            display: flex;
            gap: 17px;
            font-size: 9px;
            color: #e3ebe4;
        }

        .footer-links a:hover {
            color: #e5bd70;
        }

        .footer-info {
            font-size: 8px;
            color: #e3ebe4;
            margin-top: 8px;
        }

        @media (max-width: 760px) {
            body {
                padding: 8px;
            }

            .browser {
    max-width: 1250px;
    min-height: 650px;
    margin: auto;
    padding: 0 18px 18px;
    background: #f5f7f1;
    border: 1px solid #c9cec8;
    box-shadow: 0 2px 5px rgba(0,0,0,.15);
}

            .website {
                padding: 0 12px 14px;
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

            .nav-menu a {
                padding: 12px 0;
                font-size: 10px;
            }

            .nav-menu a.active::after {
                bottom: 3px;
            }

            .hero {
                padding: 20px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .hero-art {
                width: 120px;
                transform: scale(.75);
                transform-origin: center right;
            }

            .search-area {
                margin-left: 5px;
                margin-right: 5px;
            }

            .category-section,
            .product-section {
                margin-left: 4px;
                margin-right: 4px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 9px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer {
                flex-wrap: wrap;
            }

            .footer-links {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 420px) {
            .hero-art {
                display: none;
            }

            .search-form button {
                width: 65px;
            }

            .footer {
                align-items: flex-start;
                flex-direction: column;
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
    <a href="{{ route('public.home') }}" class="active">Beranda</a>
    <a href="{{ route('public.katalog') }}">Kategori</a>
    <a href="{{ route('public.tentang') }}">Tentang</a>
    <a href="{{ route('public.kontak') }}">Kontak</a>
</nav>


            <a href="{{ route('public.umkm.index') }}" class="nav-button">
    Daftar UMKM
</a>

        </header>

        <!-- HERO BANNER -->
        <section class="hero">

            <div class="hero-content">
                <div class="hero-label">DARI DESA UNTUK SEMUA</div>

                <h1>
                    Temukan Produk<br>
                    UMKM Lokal
                </h1>

                <p>
    {{ $informasiWebsite?->deskripsi_website
        ?? 'Dukung usaha warga dengan memilih produk unggulan langsung dari pelaku UMKM desa.' }}
</p>
            </div>

            <div class="hero-art">
                <div class="circle circle-plant">🌿</div>
                <div class="circle circle-basket">🧺</div>
                <div class="circle circle-small"></div>
            </div>

        </section>

        <!-- SEARCH -->
        <section class="search-area">

            <div class="search-tab">Jelajahi Produk +</div>

            <form action="{{ route('public.katalog') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="cari"
                    placeholder="⌕  Cari nama produk, misalnya madu, kopi, kerajinan ..."
                    value="{{ request('cari') }}"
                >

                <button type="submit">Cari</button>

            </form>

        </section>

        <!-- KATEGORI -->
        <section class="category-section" id="kategori">

            <h2 class="section-title">Kategori Produk</h2>

            <div class="category-grid">

                @forelse($kategori as $item)

                    <a href="{{ route('public.katalog', ['kategori' => $item->id_kategori]) }}"
                       class="category-card">

                        <div class="category-icon">
                            @switch($item->nama_kategori)
                                @case('Makanan & Minuman')
                                    🍲
                                    @break
                                @case('Kerajinan')
                                    🧶
                                    @break
                                @case('Pertanian')
                                    🌾
                                    @break
                                @case('Pakaian')
                                    👕
                                    @break
                                @default
                                    ✦
                            @endswitch
                        </div>

                        <strong>{{ $item->nama_kategori }}</strong>

                    </a>

                @empty

                    <p>Belum ada kategori aktif.</p>

                @endforelse

            </div>

        </section>

        <!-- PRODUK UNGGULAN -->
        <section class="product-section">

            <div class="product-heading">
                <h2>Produk Unggulan</h2>

                <a href="{{ route('public.katalog') }}">
                    Lihat Semua →
                </a>
            </div>

            <div class="product-grid">

                @forelse($produkTerbaru as $item)

                    <article class="product-card">

                        @if($item->foto_produk)
                            <img
                                src="{{ asset('storage/' . $item->foto_produk) }}"
                                alt="{{ $item->nama_produk }}"
                            >
                        @else
                            <img
                                src="https://placehold.co/500x350/e9f3e8/245c43?text=DesaMarket"
                                alt="Foto produk belum tersedia"
                            >
                        @endif

                        <div class="product-info">

                            <div class="product-category">
                                {{ $item->kategori->nama_kategori }}
                            </div>

                            <h3>{{ $item->nama_produk }}</h3>

                            <div class="product-umkm">
                                UMKM: {{ $item->umkm->nama_usaha }}
                            </div>

                            <div class="product-price">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('public.produk.detail', $item->id_produk) }}"
                               class="detail-button">
                                Lihat Produk
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="empty-product">
                        Belum ada produk yang dipublikasikan.
                    </div>

                @endforelse

            </div>

        </section>



        <!-- FOOTER -->
        <footer class="footer" id="kontak">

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
            <a href="https://wa.me/{{ $nomorAdmin }}" target="_blank">
                Hubungi Admin
            </a>
        @endif

        <a href="{{ route('public.katalog') }}">Katalog Produk</a>
    </div>

</footer>

    </main>
</div>

</body>
</html>
