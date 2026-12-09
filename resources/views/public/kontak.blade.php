<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kontak {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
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
            min-height: 650px;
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
            padding: 35px;
            border-radius: 20px;
            background: #e9f3e8;
        }

        .hero h1 {
            color: #245c43;
            font-size: 29px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #68776b;
            font-size: 13px;
            line-height: 1.8;
            max-width: 700px;
        }

        .contact-section {
            max-width: 720px;
            margin: 35px auto;
        }

        .contact-section h2 {
            text-align: center;
            color: #245c43;
            font-size: 21px;
            margin-bottom: 12px;
        }

        .contact-intro {
            text-align: center;
            color: #68776b;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .contact-card {
            background: #f8faf7;
            border: 1px solid #e0e8df;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,.05);
        }

        .contact-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #e0efe1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .contact-card h3 {
            color: #245c43;
            font-size: 17px;
            margin-bottom: 10px;
        }

        .contact-card p {
            color: #68776b;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .phone-number {
            color: #245c43;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .whatsapp-button {
            display: inline-block;
            background: #245c43;
            color: white;
            padding: 13px 24px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .whatsapp-button:hover {
            background: #367a58;
            transform: translateY(-2px);
        }

        .contact-note {
            margin-top: 20px;
            padding: 17px;
            background: #f5f7f1;
            border-left: 4px solid #367a58;
            border-radius: 6px;
            color: #68776b;
            font-size: 11px;
            line-height: 1.8;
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
            body {
                padding: 8px;
            }

            .website {
                padding: 0 14px 15px;
                border-radius: 20px;
            }

            .navbar {
                flex-wrap: wrap;
                padding: 18px 5px;
            }

            .nav-menu {
                width: 100%;
                justify-content: space-between;
                gap: 8px;
            }

            .nav-menu a {
                font-size: 10px;
            }

            .hero {
                padding: 25px;
            }

            .hero h1 {
                font-size: 23px;
            }

            .contact-card {
                padding: 22px 15px;
            }

            .footer {
                flex-direction: column;
            }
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
    } elseif (str_starts_with($nomorAdmin, '8')) {
        $nomorAdmin = '62' . $nomorAdmin;
    }
@endphp

<main class="website">

    <!-- HEADER -->
    <header class="navbar">

        <a href="{{ route('public.home') }}" class="brand">
            {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}
        </a>

        <nav class="nav-menu">
            <a href="{{ route('public.home') }}">Beranda</a>
            <a href="{{ route('public.katalog') }}">Kategori</a>
            <a href="{{ route('public.tentang') }}">Tentang</a>
            <a href="{{ route('public.kontak') }}" class="active">Kontak</a>
        </nav>

    </header>

    <!-- HERO -->
    <section class="hero">

        <h1>Hubungi Kami</h1>

        <p>
            Kami siap membantu Anda mendapatkan informasi
            mengenai produk UMKM dan layanan DesaMarket.
            Silakan hubungi admin melalui WhatsApp.
        </p>

    </section>

    <!-- KONTAK -->
    <section class="contact-section">

        <h2>Informasi Kontak</h2>

        <p class="contact-intro">
            Silakan gunakan informasi berikut untuk menghubungi
            pengelola {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}.
        </p>

        <div class="contact-card">

            <div class="contact-icon">💬</div>

            <h3>WhatsApp Admin</h3>

            <p>
                Hubungi admin untuk pertanyaan, informasi,
                maupun bantuan terkait DesaMarket.
            </p>

            @if($nomorAdmin)

                <div class="phone-number">
                    {{ $informasiWebsite->whatsapp_admin }}
                </div>

                <a
                    href="https://wa.me/{{ $nomorAdmin }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="whatsapp-button"
                >
                    Hubungi Admin via WhatsApp
                </a>

            @else

                <p>
                    Informasi nomor WhatsApp admin belum tersedia.
                </p>

            @endif

        </div>

        <div class="contact-note">
            <strong>Informasi:</strong>
            Untuk pertanyaan mengenai produk, Anda juga dapat
            menghubungi masing-masing pelaku UMKM melalui tombol
            WhatsApp yang tersedia pada halaman detail produk.
        </div>

    </section>

    <!-- FOOTER -->
    <footer class="footer">

        <div>
            <strong>
                {{ $informasiWebsite?->nama_website ?? 'DesaMarket' }}
            </strong>

            <p>Pasar Produk Lokal • Dukung UMKM Desa</p>
        </div>

        <a href="{{ route('public.home') }}">
            Kembali ke Beranda →
        </a>

    </footer>

</main>

</body>
</html>
