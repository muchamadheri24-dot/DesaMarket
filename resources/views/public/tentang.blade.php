<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #e9ece8;
            color: #26382d;
            padding: 20px;
        }

        a { text-decoration: none; color: inherit; }

        .website {
            max-width: 1160px;
            margin: auto;
            background: white;
            border: 1px solid #dce2d9;
            border-radius: 30px;
            padding: 0 30px 25px;
        }

        .navbar {
            min-height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 2px solid #e9ece8;
        }

        .brand {
            color: #245c43;
            font-size: 19px;
            font-weight: bold;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-menu a {
            font-size: 12px;
            color: #52645a;
        }

        .nav-menu a.active {
            color: #245c43;
            font-weight: bold;
        }

        .hero {
            margin-top: 25px;
            padding: 40px;
            border-radius: 20px;
            background: #e9f3e8;
        }

        .hero h1 {
            color: #245c43;
            font-size: 30px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #68776b;
            font-size: 14px;
            line-height: 1.8;
            max-width: 750px;
        }

        .content {
            padding: 35px 10px;
        }

        .content h2 {
            color: #245c43;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .content p {
            color: #68776b;
            font-size: 13px;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 25px;
        }

        .benefit-card {
            padding: 22px;
            border: 1px solid #e0e8df;
            border-radius: 12px;
            background: #f8faf7;
        }

        .benefit-card h3 {
            color: #245c43;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .benefit-card p {
            font-size: 11px;
            margin: 0;
        }

        .footer {
            background: #245c43;
            color: white;
            padding: 22px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .footer p {
            font-size: 10px;
            color: #e0e9e1;
            margin-top: 7px;
        }

        .footer a {
            font-size: 11px;
            color: white;
        }

        @media(max-width: 650px) {
            body { padding: 8px; }
            .website { padding: 0 14px 15px; }
            .navbar { flex-wrap: wrap; padding: 18px 5px; }
            .nav-menu { width: 100%; justify-content: space-between; gap: 8px; }
            .hero { padding: 25px; }
            .hero h1 { font-size: 23px; }
            .benefits { grid-template-columns: 1fr; }
            .footer { flex-direction: column; }
        }
    </style>
</head>

<body>

<main class="website">

    <header class="navbar">
        <a href="{{ route('public.home') }}" class="brand">
            {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}
        </a>

        <nav class="nav-menu">
            <a href="{{ route('public.home') }}">Beranda</a>
            <a href="{{ route('public.katalog') }}">Kategori</a>
            <a href="{{ route('public.tentang') }}" class="active">Tentang</a>
            <a href="{{ route('public.kontak') }}">Kontak</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Tentang {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}</h1>

        <p>
            {{ $informasiWebsite?->deskripsi_website
                ?? 'Platform digital untuk memperkenalkan dan memasarkan produk unggulan UMKM desa.' }}
        </p>
    </section>

    <section class="content">
        <h2>Mengenal DesaMarket</h2>

        <p>
            DesaMarket merupakan marketplace berbasis web yang dirancang
            untuk memperkenalkan berbagai produk unggulan dari pelaku
            Usaha Mikro, Kecil, dan Menengah (UMKM) desa.
        </p>

        <p>
            Melalui DesaMarket, masyarakat dapat menemukan informasi
            produk, mengenal pelaku usaha lokal, serta menghubungi
            penjual secara langsung melalui WhatsApp.
        </p>

        <h2>Tujuan dan Manfaat</h2>

        <div class="benefits">
            <div class="benefit-card">
                <h3>🌱 Mendukung UMKM</h3>
                <p>Membantu memperkenalkan produk lokal agar lebih dikenal masyarakat luas.</p>
            </div>

            <div class="benefit-card">
                <h3>🛍️ Memudahkan Konsumen</h3>
                <p>Memudahkan masyarakat mencari informasi produk dan menghubungi penjual.</p>
            </div>

            <div class="benefit-card">
                <h3>🤝 Mengembangkan Ekonomi Desa</h3>
                <p>Mendorong pemanfaatan teknologi digital untuk mendukung perekonomian masyarakat.</p>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div>
            <strong>{{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}</strong>
            <p>Pasar Produk Lokal • Dukung UMKM Desa</p>
        </div>

        <a href="{{ route('public.kontak') }}">Hubungi Kami →</a>
    </footer>

</main>

</body>
</html>
