<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk | {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}</title>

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
            margin: auto;
            background: white;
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
            align-items: center;
            justify-content: center;
            font-size: 17px;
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
            white-space: nowrap;
        }

        /* PAGE INTRO */

        .page-banner {
            margin: 18px 2px 0;
            padding: 25px 32px;
            min-height: 145px;
            border-radius: 20px;
            background: #e9f3e8;
            border: 1px solid #e2eae0;
            box-shadow: 0 2px 4px rgba(0,0,0,.13);
        }

        .page-label {
            display: inline-block;
            padding: 7px 20px;
            border-radius: 5px;
            background: #d8e9d8;
            color: #245c43;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .page-banner h1 {
            font-size: 27px;
            color: #245c43;
            margin-bottom: 8px;
        }

        .page-banner p {
            font-size: 11px;
            line-height: 1.6;
            color: #68776b;
        }

        /* SEARCH AND FILTER */

        .filter-area {
            margin: 22px 14px 0;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 17px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            height: 43px;
            padding: 0 17px;
            border: 1px solid #d8dfd8;
            border-radius: 7px;
            box-shadow: 0 2px 4px rgba(0,0,0,.13);
            font-size: 11px;
            outline: none;
        }

        .search-form button {
            width: 90px;
            background: #245c43;
            border: none;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 11px;
        }

        .filter-title {
            font-size: 14px;
            margin-bottom: 10px;
            color: #35483a;
        }

        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .category-filter a {
            padding: 8px 13px;
            background: white;
            border: 1px solid #dce4dc;
            border-radius: 6px;
            color: #52645a;
            font-size: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }

        .category-filter a.active,
        .category-filter a:hover {
            background: #245c43;
            color: white;
            border-color: #245c43;
        }

        /* PRODUCT LIST */

        .product-section {
            margin: 27px 14px 0;
        }

        .product-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .product-heading h2 {
            color: #245c43;
            font-size: 19px;
        }

        .result-count {
            font-size: 10px;
            color: #778479;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .product-card {
            border: 1px solid #e4e9e2;
            border-radius: 9px;
            overflow: hidden;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,.09);
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 12px rgba(36,92,67,.13);
        }

        .product-card img {
            display: block;
            width: 100%;
            height: 165px;
            object-fit: cover;
        }

        .no-image {
            height: 165px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9f3e8;
            font-size: 42px;
        }

        .product-info {
            padding: 14px;
        }

        .product-category {
            font-size: 10px;
            color: #367a58;
            font-weight: bold;
        }

        .product-info h3 {
            font-size: 14px;
            color: #245c43;
            margin: 9px 0;
        }

        .product-umkm {
            font-size: 10px;
            color: #7b887e;
            margin-bottom: 12px;
        }

        .product-price {
            font-size: 15px;
            color: #245c43;
            font-weight: bold;
            margin-bottom: 13px;
        }

        .detail-button {
            display: block;
            text-align: center;
            padding: 10px;
            border: 1px solid #245c43;
            border-radius: 5px;
            color: #245c43;
            font-size: 11px;
            font-weight: bold;
        }

        .detail-button:hover {
            background: #245c43;
            color: white;
        }

        .empty-product {
            grid-column: 1 / -1;
            text-align: center;
            background: white;
            border: 1px dashed #cbd8cc;
            border-radius: 10px;
            padding: 45px 20px;
            color: #718075;
            font-size: 12px;
        }

        /* PAGINATION */

        .pagination {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav > div:last-child {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #dce4dc;
            border-radius: 5px;
            font-size: 11px;
            color: #245c43;
            background: white;
        }

        .pagination span[aria-current="page"] span {
            background: #245c43;
            color: white;
        }

        /* FOOTER */

        .footer {
            min-height: 75px;
            background: #245c43;
            color: white;
            border-radius: 10px;
            margin-top: 28px;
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
            font-size: 8px;
            color: #e3ebe4;
            margin-top: 7px;
        }

        .footer-links {
            display: flex;
            gap: 17px;
            font-size: 9px;
            color: #e3ebe4;
        }

        @media(max-width: 900px) {
            .product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            body {
                padding: 8px;
            }

            .browser {
                padding: 8px;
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

            .page-banner {
                padding: 20px;
            }

            .page-banner h1 {
                font-size: 22px;
            }

            .filter-area,
            .product-section {
                margin-left: 4px;
                margin-right: 4px;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .product-card img,
            .no-image {
                height: 130px;
            }

            .footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer-links {
                flex-wrap: wrap;
            }
        }

        @media(max-width: 380px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .search-form button {
                width: 65px;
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


            <a href="{{ route('public.umkm.index') }}" class="nav-button">
    Daftar UMKM
</a>

        </header>

        <!-- BANNER -->
        <section class="page-banner">
            <div class="page-label">PRODUK UNGGULAN DESA</div>
            <h1>Katalog Produk UMKM</h1>
            <p>
    {{ $informasiWebsite?->deskripsi_website
        ?? 'Jelajahi berbagai produk lokal pilihan dari pelaku UMKM desa. Temukan produk yang sesuai dengan kebutuhan Anda.' }}
</p>
        </section>

        <!-- SEARCH DAN FILTER -->
        <section class="filter-area">

            <form action="{{ route('public.katalog') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari nama produk, misalnya madu, kopi, kerajinan ..."
                >

                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif

                <button type="submit">Cari</button>

            </form>

            <h3 class="filter-title">Filter Kategori</h3>

            <div class="category-filter">

                <a href="{{ route('public.katalog') }}"
                   class="{{ !request('kategori') ? 'active' : '' }}">
                    Semua Produk
                </a>

                @foreach($kategori as $item)

                    <a href="{{ route('public.katalog', array_filter([
                        'kategori' => $item->id_kategori,
                        'cari' => request('cari')
                    ])) }}"
                       class="{{ request('kategori') == $item->id_kategori ? 'active' : '' }}">
                        {{ $item->nama_kategori }}
                    </a>

                @endforeach

            </div>

        </section>

        <!-- DAFTAR PRODUK -->
        <section class="product-section">

            <div class="product-heading">
                <h2>Daftar Produk</h2>

                <span class="result-count">
                    {{ $produk->total() }} produk ditemukan
                </span>
            </div>

            <div class="product-grid">

                @forelse($produk as $item)

                    <article class="product-card">

                        @if($item->foto_produk)

                            <img
                                src="{{ asset('storage/' . $item->foto_produk) }}"
                                alt="{{ $item->nama_produk }}"
                            >

                        @else

                            <div class="no-image">🌿</div>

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
                        <h3>Produk Belum Tersedia</h3>
                        <p>
                            Belum ada produk yang sesuai dengan pencarian atau kategori Anda.
                        </p>
                    </div>

                @endforelse

            </div>

            <div class="pagination">
                {{ $produk->links() }}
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
            <a href="https://wa.me/{{ $nomorAdmin }}" target="_blank">
                Hubungi Admin
            </a>
        @endif

        <a href="{{ route('public.home') }}">
            Beranda
        </a>
    </div>

</footer>

    </main>

</div>

</body>
</html>
