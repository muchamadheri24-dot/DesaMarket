<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Website | DesaMarket Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7f1;
            color: #34453a;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 235px;
            background: #245c43;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .brand span {
            color: #ddaa4b;
        }

        .subtitle {
            font-size: 10px;
            color: #d6e4d9;
            margin-bottom: 35px;
        }

        .menu-label {
            font-size: 10px;
            color: #b9d0bf;
            margin: 20px 10px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 12px;
            margin-bottom: 6px;
            border-radius: 7px;
            color: #e7f0e9;
            font-size: 13px;
            text-decoration: none;
        }

        .menu a:hover,
        .menu a.active {
            background: #367a58;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 21px;
            color: #245c43;
        }

        .admin-label {
            background: white;
            border: 1px solid #e1e8df;
            border-radius: 7px;
            padding: 10px 16px;
            font-size: 12px;
            color: #52645a;
        }

        .page-title {
            margin-bottom: 24px;
        }

        .page-title h1 {
            font-size: 25px;
            color: #245c43;
            margin-bottom: 8px;
        }

        .page-title p {
            font-size: 13px;
            color: #778479;
            line-height: 1.6;
        }

        .alert-success {
            background: #e6f3e8;
            border: 1px solid #c8e3ce;
            color: #245c43;
            padding: 14px 17px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fff0ed;
            border: 1px solid #f2c8c0;
            color: #a33b2e;
            padding: 14px 17px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border: 1px solid #e3e9e1;
            border-radius: 12px;
            padding: 27px;
            box-shadow: 0 3px 10px rgba(36,92,67,.05);
            max-width: 850px;
        }

        .card h3 {
            color: #245c43;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .card-description {
            color: #7a877c;
            font-size: 12px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #405346;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            border: 1px solid #dce4dc;
            background: #fcfdfb;
            border-radius: 7px;
            padding: 13px 14px;
            font-size: 13px;
            font-family: Arial, sans-serif;
            color: #34453a;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #367a58;
            box-shadow: 0 0 0 3px rgba(54,122,88,.09);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-group small {
            display: block;
            color: #8a968c;
            font-size: 11px;
            margin-top: 7px;
        }

        .error-text {
            color: #b33c32;
            font-size: 11px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            padding-top: 10px;
            border-top: 1px solid #edf0eb;
        }

        .save-button {
            border: none;
            background: #245c43;
            color: white;
            padding: 13px 24px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .save-button:hover {
            background: #367a58;
        }

        @media(max-width: 750px) {
            .sidebar {
                width: 75px;
                padding: 20px 9px;
            }

            .brand,
            .subtitle,
            .menu-label {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
                padding: 14px 5px;
            }

            .main {
                padding: 22px 15px;
            }

            .card {
                padding: 19px;
            }

            .topbar h2 {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">Desa<span>Market</span></div>
        <div class="subtitle">ADMINISTRATOR PANEL</div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}">▦ Dashboard</a>
            <a href="{{ route('admin.umkm.index') }}">▣ Data UMKM</a>
            <a href="{{ route('admin.kategori.index') }}">◈ Kategori</a>
            <a href="{{ route('admin.produk.index') }}">▤ Produk</a>
            <a href="{{ route('admin.informasi.index') }}" class="active">⚙ Informasi Website</a>
        </nav>

        <div class="menu-label">AKUN</div>

        <nav class="menu">
            <a href="{{ route('login') }}">↪ Keluar</a>
        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <h2>Pengaturan Website</h2>

            <div class="admin-label">
                ADMIN: {{ session('admin_nama') }}
            </div>
        </div>

        <div class="page-title">
            <h1>Informasi Website</h1>
            <p>
                Kelola identitas dan informasi kontak yang digunakan
                pada website publik DesaMarket.
            </p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                Terdapat kesalahan pada pengisian formulir.
            </div>
        @endif

        <section class="card">

            <h3>Identitas DesaMarket</h3>

            <p class="card-description">
                Perubahan informasi akan disimpan ke database
                dan dapat digunakan pada halaman publik.
            </p>

            <form action="{{ route('admin.informasi.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_website">Nama Website</label>

                    <input
                        type="text"
                        id="nama_website"
                        name="nama_website"
                        value="{{ old('nama_website', $informasi->nama_website ?? 'DesaMarket') }}"
                        placeholder="Masukkan nama website"
                        required
                    >

                    @error('nama_website')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi_website">Deskripsi Website</label>

                    <textarea
                        id="deskripsi_website"
                        name="deskripsi_website"
                        placeholder="Tuliskan deskripsi DesaMarket"
                    >{{ old('deskripsi_website', $informasi->deskripsi_website ?? '') }}</textarea>

                    @error('deskripsi_website')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="whatsapp_admin">WhatsApp Admin</label>

                    <input
                        type="text"
                        id="whatsapp_admin"
                        name="whatsapp_admin"
                        value="{{ old('whatsapp_admin', $informasi->whatsapp_admin ?? '') }}"
                        placeholder="Contoh: 081234567890"
                    >

                    <small>
                        Masukkan nomor WhatsApp yang dapat dihubungi pengunjung.
                    </small>

                    @error('whatsapp_admin')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="save-button">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
