<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data UMKM | DesaMarket</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: #e9ece7;
            color: #293b31;
            padding: 16px;
        }

        .layout {
            max-width: 1250px;
            min-height: 680px;
            margin: auto;
            background: #f5f7f1;
            border: 1px solid #d3d8d0;
            box-shadow: 0 2px 5px #0002;
            padding: 0 18px 18px;
        }

        .browser-top {
            height: 38px;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 0 14px;
            background: #f5f7f1;
            border: 1px solid #e0e4de;
            border-radius: 8px;
        }


        .address {
            margin: auto;
            width: 40%;
            text-align: center;
            font-size: 7px;
            color: #68776d;
            background: white;
            padding: 5px;
            border-radius: 4px;
        }

        .dashboard {
            display: flex;
            min-height: 625px;
            background: white;
            border-radius: 0 0 40px 0;
            overflow: hidden;
        }

        .sidebar {
            width: 215px;
            flex-shrink: 0;
            background: #245C43;
            color: white;
            padding: 35px 18px 22px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 65px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #1c513a;
            display: grid;
            place-items: center;
        }

        .brand-caption {
            font-size: 7px;
            color: #c5d9cb;
        }

        .menu-title {
            font-size: 9px;
            font-weight: bold;
            margin: 0 8px 18px;
            color: #d3e1d7;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .menu a {
            min-height: 43px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 13px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
        }

        .menu a:hover,
        .menu a.active {
            background: #367A58;
        }

        .logout {
            margin-top: auto;
        }

        .logout button {
            background: transparent;
            border: 0;
            color: white;
            padding: 10px 12px;
            cursor: pointer;
            font-size: 10px;
            font-weight: 600;
        }

        .content {
            flex: 1;
            min-width: 0;
            padding: 28px 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .breadcrumb {
            font-size: 9px;
            font-weight: 750;
            letter-spacing: .7px;
            color: #64766a;
        }

        .user {
            background: #f5f7f1;
            border: 1px solid #e1e6df;
            border-radius: 7px;
            padding: 10px 15px;
            font-size: 9px;
            font-weight: 650;
            box-shadow: 0 1px 4px #0002;
        }

        h1 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .description {
            color: #77847a;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            border: 1px solid #e3e8e1;
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 3px #0002;
        }

        .panel h2 {
            font-size: 15px;
            margin-bottom: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .field {
            margin-bottom: 14px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dce3dc;
            border-radius: 7px;
            outline: none;
            background: #f8faf6;
            font-size: 12px;
            color: #34453b;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #367A58;
        }

        textarea {
            min-height: 75px;
            resize: vertical;
        }

        .primary-button {
            background: #245C43;
            color: white;
            border: 0;
            border-radius: 6px;
            padding: 11px 20px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .primary-button:hover {
            background: #367A58;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .success {
            background: #e8f3e9;
            color: #286143;
        }

        .error {
            background: #fff0ed;
            color: #a33e32;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            min-width: 850px;
            font-size: 11px;
        }

        th {
            background: #f5f7f1;
            color: #65766b;
            text-align: left;
            padding: 13px 12px;
            font-size: 9px;
        }

        td {
            padding: 14px 12px;
            border-top: 1px solid #e4e8e3;
            border-bottom: 1px solid #e4e8e3;
            background: white;
            vertical-align: middle;
        }

        tbody tr {
            box-shadow: 0 2px 3px #0002;
        }

        .badge-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .menunggu {
            background: #f8efd9;
            color: #98702d;
        }

        .terverifikasi {
            background: #e8f2e8;
            color: #286143;
        }

        .ditolak {
            background: #f8e6e3;
            color: #a74b40;
        }

        .action {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .edit-button,
        .delete-button {
            border: 0;
            border-radius: 5px;
            padding: 7px 10px;
            font-size: 9px;
            font-weight: 700;
            cursor: pointer;
        }

        .edit-button {
            background: #e8f2e8;
            color: #245C43;
        }

        .delete-button {
            background: #f8e6e3;
            color: #a74b40;
        }

        .edit-form {
            display: none;
            margin-top: 12px;
            padding: 14px;
            background: #f5f7f1;
            border-radius: 8px;
            min-width: 260px;
        }

        .edit-form:target {
            display: block;
        }

        .edit-form input,
        .edit-form textarea,
        .edit-form select {
            margin-bottom: 8px;
        }

        .empty {
            text-align: center;
            color: #78847c;
            padding: 25px;
        }

        @media(max-width: 850px) {
            .sidebar { width: 175px; }
            .content { padding: 22px 15px; }
        }

        @media(max-width: 600px) {
            body { padding: 5px; }
            .dashboard { flex-direction: column; }
            .sidebar { width: 100%; padding: 18px; }
            .brand { margin-bottom: 20px; }
            .menu { display: grid; grid-template-columns: repeat(2, 1fr); }
            .logout { margin-top: 10px; }
            .content { padding: 20px 12px; }
            .form-grid { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
        }
    </style>
</head>

<body>

<div class="layout">

    <div class="browser-top">
       
        <div class="address"></div>
    </div>

    <div class="dashboard">

        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">✦</div>
                <div class="brand-caption">PASAR PRODUK LOKAL</div>
            </div>

            <div class="menu-title">MENU ADMIN</div>

            <nav class="menu">
                <a href="{{ route('admin.dashboard') }}">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ route('admin.umkm.index') }}" class="active">
                    <span>♟</span> Data UMKM
                </a>

                <a href="{{ route('admin.kategori.index') }}">
                    <span>◆</span> Kategori
                </a>

                <a href="{{ route('admin.produk.index') }}">
                <span>▣</span> Produk
                </a>

                <a href="{{ route('admin.informasi.index') }}"
   class="{{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
    <span>⚙</span> Informasi Website
</a>
            </nav>

            <form action="{{ route('admin.logout') }}" method="POST" class="logout">
                @csrf
                <button type="submit">↪ &nbsp; Logout</button>
            </form>

        </aside>

        <main class="content">

            <div class="topbar">
                <div class="breadcrumb">ADMIN / DATA UMKM</div>
                <div class="user">
                    ◉ &nbsp; {{ session('admin_nama', 'Administrator') }} &nbsp;⌄
                </div>
            </div>

            <h1>Data UMKM</h1>
            <p class="description">
                Kelola informasi usaha mikro, kecil, dan menengah di DesaMarket.
            </p>

            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <section class="panel">

                <h2>+ Tambah Data UMKM</h2>

                <form action="{{ route('admin.umkm.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">

                        <div class="field">
                            <label>Nama Usaha</label>
                            <input type="text" name="nama_usaha"
                                value="{{ old('nama_usaha') }}"
                                placeholder="Contoh: Madu Sejahtera" required>
                        </div>

                        <div class="field">
                            <label>Nama Pemilik</label>
                            <input type="text" name="nama_pemilik"
                                value="{{ old('nama_pemilik') }}"
                                placeholder="Nama pemilik usaha" required>
                        </div>

                        <div class="field">
                            <label>Nomor WhatsApp</label>
                            <input type="text" name="no_whatsapp"
                                value="{{ old('no_whatsapp') }}"
                                placeholder="Contoh: 081234567890" required>
                        </div>

                        <div class="field">
                            <label>Alamat Usaha</label>
                            <input type="text" name="alamat"
                                value="{{ old('alamat') }}"
                                placeholder="Alamat lengkap usaha" required>
                        </div>

                        <div class="field">
                            <label>Latitude (Opsional)</label>
                            <input type="number" step="any" name="latitude"
                                value="{{ old('latitude') }}"
                                placeholder="Contoh: -8.0123456">
                        </div>

                        <div class="field">
                            <label>Longitude (Opsional)</label>
                            <input type="number" step="any" name="longitude"
                                value="{{ old('longitude') }}"
                                placeholder="Contoh: 110.6123456">
                        </div>

                        <div class="field full">
                            <label>Deskripsi Usaha</label>
                            <textarea name="deskripsi_usaha"
                                placeholder="Tuliskan deskripsi usaha UMKM...">{{ old('deskripsi_usaha') }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="primary-button">
                        Simpan Data UMKM
                    </button>
                </form>

            </section>

            <section class="panel">

                <h2>Daftar UMKM</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Usaha</th>
                                <th>Pemilik</th>
                                <th>WhatsApp</th>
                                <th>Alamat</th>
                                <th>Verifikasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($umkms as $index => $umkm)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td><strong>{{ $umkm->nama_usaha }}</strong></td>

                                    <td>{{ $umkm->nama_pemilik }}</td>

                                    <td>{{ $umkm->no_whatsapp }}</td>

                                    <td>{{ $umkm->alamat }}</td>

                                    <td>
                                        <span class="badge-status {{ $umkm->status_verifikasi }}">
                                            {{ ucfirst($umkm->status_verifikasi) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action">
                                            <a href="#edit-{{ $umkm->id_umkm }}">
                                                <button type="button" class="edit-button">
                                                    Edit
                                                </button>
                                            </a>

                                            <form
                                                action="{{ route('admin.umkm.destroy', $umkm->id_umkm) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data UMKM ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete-button">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <div id="edit-{{ $umkm->id_umkm }}" class="edit-form">

                                            <form
                                                action="{{ route('admin.umkm.update', $umkm->id_umkm) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <label>Nama Usaha</label>
                                                <input type="text" name="nama_usaha"
                                                    value="{{ $umkm->nama_usaha }}" required>

                                                <label>Nama Pemilik</label>
                                                <input type="text" name="nama_pemilik"
                                                    value="{{ $umkm->nama_pemilik }}" required>

                                                <label>WhatsApp</label>
                                                <input type="text" name="no_whatsapp"
                                                    value="{{ $umkm->no_whatsapp }}" required>

                                                <label>Alamat</label>
                                                <textarea name="alamat" required>{{ $umkm->alamat }}</textarea>

                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi_usaha">{{ $umkm->deskripsi_usaha }}</textarea>

                                                <label>Latitude</label>
                                                <input type="number" step="any" name="latitude"
                                                    value="{{ $umkm->latitude }}">

                                                <label>Longitude</label>
                                                <input type="number" step="any" name="longitude"
                                                    value="{{ $umkm->longitude }}">

                                                <label>Status Verifikasi</label>
                                                <select name="status_verifikasi" required>
                                                    <option value="menunggu"
                                                        {{ $umkm->status_verifikasi == 'menunggu' ? 'selected' : '' }}>
                                                        Menunggu
                                                    </option>
                                                    <option value="terverifikasi"
                                                        {{ $umkm->status_verifikasi == 'terverifikasi' ? 'selected' : '' }}>
                                                        Terverifikasi
                                                    </option>
                                                    <option value="ditolak"
                                                        {{ $umkm->status_verifikasi == 'ditolak' ? 'selected' : '' }}>
                                                        Ditolak
                                                    </option>
                                                </select>

                                                <button type="submit" class="primary-button">
                                                    Simpan Perubahan
                                                </button>

                                                <a href="{{ route('admin.umkm.index') }}">Tutup</a>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty">
                                        Belum ada data UMKM. Silakan tambahkan data pertama.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>

        </main>
    </div>
</div>

</body>
</html>
