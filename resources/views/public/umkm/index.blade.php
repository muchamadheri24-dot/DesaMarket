<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori UMKM | {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e9ece8;
            color: #26382d;
            padding: 20px;
        }

        a { text-decoration: none; color: inherit; }

        .website {
            max-width: 1160px;
            margin: auto;
            background: white;
            border-radius: 30px;
            border: 2px solid #dce2d9;
            padding: 0 25px 22px;
        }

        .navbar {
            min-height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #e9ece8;
            padding: 12px;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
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
            font-size: 8px;
            color: #6b796e;
            margin-top: 3px;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
            font-size: 11px;
            color: #52645a;
        }

        .nav-button {
            background: #245c43;
            color: white;
            border-radius: 6px;
            padding: 12px 18px;
            font-size: 10px;
            font-weight: bold;
        }

        .banner {
            margin-top: 20px;
            padding: 28px;
            background: #e9f3e8;
            border-radius: 18px;
        }

        .banner-label {
            display: inline-block;
            background: #d8e9d8;
            color: #245c43;
            padding: 7px 15px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .banner h1 {
            color: #245c43;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .banner p {
            color: #68776b;
            font-size: 12px;
            line-height: 1.7;
        }

        .search-area {
            margin: 25px 12px;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            height: 43px;
            padding: 0 15px;
            border: 1px solid #d8dfd8;
            border-radius: 7px;
            font-size: 12px;
        }

        .search-form button {
            background: #245c43;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0 25px;
            cursor: pointer;
            font-weight: bold;
        }

        .section-heading {
            margin: 25px 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .section-heading h2 {
            color: #245c43;
            font-size: 19px;
        }

        .section-heading span {
            font-size: 11px;
            color: #778479;
        }

        .umkm-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin: 0 12px;
        }

        .umkm-card {
            border: 1px solid #e1e9df;
            border-radius: 10px;
            padding: 20px;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,.07);
        }

        .umkm-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #e9f3e8;
            font-size: 24px;
            margin-bottom: 14px;
        }

        .status {
            display: inline-block;
            background: #e3f2e5;
            color: #245c43;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .umkm-card h3 {
            color: #245c43;
            font-size: 15px;
            margin-bottom: 9px;
        }

        .umkm-card p {
            font-size: 11px;
            color: #6c796e;
            line-height: 1.7;
            margin-bottom: 7px;
        }

        .description {
            min-height: 55px;
        }

        .contact-button {
            display: block;
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
            background: #245c43;
            color: white;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
        }

        .contact-button:hover,
        .nav-button:hover {
            background: #367a58;
        }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px 20px;
            background: #f5f8f3;
            border-radius: 10px;
            color: #718075;
            font-size: 12px;
        }

        .pagination {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        .pagination nav > div:first-child { display: none; }

        .pagination nav > div:last-child {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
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

        .footer {
            margin-top: 30px;
            padding: 20px 25px;
            background: #245c43;
            color: white;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .footer-brand { font-weight: bold; font-size: 15px; }
        .footer-info { font-size: 9px; color: #e3ebe4; margin-top: 7px; }
        .footer-links { display: flex; gap: 17px; font-size: 10px; }

        @media(max-width: 750px) {
            body { padding: 8px; }
            .website { padding: 0 12px 15px; border-radius: 22px; }
            .navbar { flex-wrap: wrap; }
            .nav-menu { order: 3; width: 100%; justify-content: space-around; }
            .umkm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .footer { flex-direction: column; align-items: flex-start; }
            .footer-links { flex-wrap: wrap; }
        }

        @media(max-width: 450px) {
            .umkm-grid { grid-template-columns: 1fr; }
            .banner h1 { font-size: 22px; }
        }
    </style>
</head>

<body>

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
    <a href="{{ route('public.katalog') }}">Kategori</a>
    <a href="{{ route('public.tentang') }}">Tentang</a>
    <a href="{{ route('public.kontak') }}">Kontak</a>
</nav>



        <a href="{{ route('public.katalog') }}" class="nav-button">
            Jelajahi Produk
        </a>
    </header>

    <!-- BANNER -->
    <section class="banner">
        <div class="banner-label">MITRA USAHA LOKAL</div>
        <h1>Direktori UMKM Desa</h1>
        <p>
            {{ $informasiWebsite?->deskripsi_website
                ?? 'Kenali pelaku UMKM lokal dan temukan berbagai usaha unggulan masyarakat desa.' }}
        </p>
    </section>

    <!-- PENCARIAN -->
    <section class="search-area">
        <form action="{{ route('public.umkm.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nama usaha atau deskripsi UMKM..."
            >
            <button type="submit">Cari</button>
        </form>
    </section>

    <!-- DAFTAR UMKM -->
    <section>
        <div class="section-heading">
            <h2>Daftar UMKM Terverifikasi</h2>
            <span>{{ $daftarUmkm->total() }} UMKM ditemukan</span>
        </div>

        <div class="umkm-grid">

            @forelse($daftarUmkm as $item)

                @php
                    $nomorWa = preg_replace('/\D+/', '', $item->no_whatsapp ?? '');

                    if (str_starts_with($nomorWa, '0')) {
                        $nomorWa = '62' . substr($nomorWa, 1);
                    }

                    $pesan = 'Halo, saya ingin mengetahui informasi mengenai '
                        . $item->nama_usaha . '.';

                    $linkWa = 'https://wa.me/' . $nomorWa
                        . '?text=' . urlencode($pesan);
                @endphp

                <article class="umkm-card">
                    <div class="umkm-icon">🏪</div>

                    <span class="status">✓ Terverifikasi</span>

                    <h3>{{ $item->nama_usaha }}</h3>

                    <p>
                        <strong>Pemilik:</strong>
                        {{ $item->nama_pemilik }}
                    </p>

                    <p>
                        <strong>Alamat:</strong>
                        {{ $item->alamat }}
                    </p>

                    <p class="description">
                        {{ $item->deskripsi_usaha ?: 'Informasi usaha belum tersedia.' }}
                    </p>

                    @if($nomorWa)
                        <a href="{{ $linkWa }}"
                           class="contact-button"
                           target="_blank"
                           rel="noopener noreferrer">
                            Hubungi UMKM via WhatsApp
                        </a>
                    @endif
                </article>

            @empty

                <div class="empty">
                    <h3>Belum Ada UMKM Tersedia</h3>
                    <p>
                        Belum ditemukan UMKM terverifikasi
                        yang sesuai dengan pencarian Anda.
                    </p>
                </div>

            @endforelse

        </div>

        <div class="pagination">
            {{ $daftarUmkm->links() }}
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div>
            <div class="footer-brand">
                {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}
            </div>
            <div class="footer-info">
                Produk lokal pilihan • Dukung UMKM desa
            </div>
        </div>

        <div class="footer-links">
            <a href="{{ route('public.home') }}">Beranda</a>
            <a href="{{ route('public.katalog') }}">Katalog</a>

            @if($nomorAdmin)
                <a href="https://wa.me/{{ $nomorAdmin }}"
                   target="_blank"
                   rel="noopener noreferrer">
                    Hubungi Admin
                </a>
            @endif
        </div>
    </footer>

</main>

</body>
</html>
