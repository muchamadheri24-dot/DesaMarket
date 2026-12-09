<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk | DesaMarket</title>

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

        input[type="file"] {
            background: white;
        }

        .hint {
            display: block;
            color: #78847c;
            font-size: 10px;
            margin-top: 6px;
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
            padding: 13px 12px;
            border-top: 1px solid #e4e8e3;
            border-bottom: 1px solid #e4e8e3;
            background: white;
            vertical-align: middle;
        }

        tbody tr {
            box-shadow: 0 2px 3px #0002;
        }

        .product-photo {
            width: 55px;
            height: 48px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e7e0;
        }

        .no-photo {
            width: 55px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 6px;
            background: #f1f4ee;
            color: #849087;
            font-size: 9px;
        }

        .badge-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .draft {
            background: #f8efd9;
            color: #98702d;
        }

        .aktif, .dipublikasikan {
            background: #e8f2e8;
            color: #286143;
        }

        .nonaktif {
            background: #f8e6e3;
            color: #a74b40;
        }

        .action {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .edit-button, .delete-button {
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

                <a href="{{ route('admin.umkm.index') }}">
                    <span>♟</span> Data UMKM
                </a>

                <a href="{{ route('admin.kategori.index') }}">
                    <span>◆</span> Kategori
                </a>

                <a href="{{ route('admin.produk.index') }}" class="active">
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
                <div class="breadcrumb">ADMIN / PRODUK</div>
                <div class="user">
                    ◉ &nbsp; {{ session('admin_nama', 'Administrator') }} &nbsp;⌄
                </div>
            </div>

            <h1>Data Produk</h1>
            <p class="description">
                Kelola produk unggulan dari pelaku UMKM DesaMarket.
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

                <h2>+ Tambah Produk</h2>

                <form action="{{ route('admin.produk.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-grid">

                        <div class="field">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk"
                                value="{{ old('nama_produk') }}"
                                placeholder="Contoh: Madu Hutan Asli" required>
                        </div>

                        <div class="field">
                            <label>Harga Produk (Rp)</label>
                            <input type="number" name="harga"
                                value="{{ old('harga') }}"
                                min="0" step="0.01"
                                placeholder="Contoh: 75000" required>
                        </div>

                        <div class="field">
                            <label>UMKM Pemilik</label>
                            <select name="id_umkm" required>
                                <option value="">-- Pilih UMKM --</option>
                                @foreach($umkms as $umkm)
                                    <option value="{{ $umkm->id_umkm }}"
                                        {{ old('id_umkm') == $umkm->id_umkm ? 'selected' : '' }}>
                                        {{ $umkm->nama_usaha }}
                                        ({{ ucfirst($umkm->status_verifikasi) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>Kategori Produk</label>
                            <select name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id_kategori }}"
                                        {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field full">
                            <label>Foto Produk</label>
                            <input type="file" name="foto_produk"
                                accept=".jpg,.jpeg,.png,.webp">
                            <span class="hint">Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</span>
                        </div>

                        <div class="field full">
                            <label>Deskripsi Singkat</label>
                            <input type="text" name="deskripsi_singkat"
                                value="{{ old('deskripsi_singkat') }}"
                                maxlength="255"
                                placeholder="Deskripsi singkat produk">
                        </div>

                        <div class="field full">
                            <label>Deskripsi Lengkap</label>
                            <textarea name="deskripsi_lengkap"
                                placeholder="Jelaskan detail produk...">{{ old('deskripsi_lengkap') }}</textarea>
                        </div>

                        <div class="field">
                            <label>Status Publikasi</label>
                            <select name="status_publikasi" required>
                                <option value="draft">Draft</option>
                                <option value="aktif">Aktif</option>
                                <option value="dipublikasikan">Dipublikasikan</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>

                    </div>

                    <button type="submit" class="primary-button">
                        Simpan Produk
                    </button>
                </form>

            </section>

            <section class="panel">

                <h2>Daftar Produk</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Foto</th>
                                <th>Nama Produk</th>
                                <th>UMKM</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($produks as $index => $produk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        @if($produk->foto_produk)
                                            <img
                                                class="product-photo"
                                                src="{{ asset('storage/'.$produk->foto_produk) }}"
                                                alt="{{ $produk->nama_produk }}">
                                        @else
                                            <div class="no-photo">No Foto</div>
                                        @endif
                                    </td>

                                    <td><strong>{{ $produk->nama_produk }}</strong></td>

                                    <td>{{ $produk->umkm->nama_usaha ?? '-' }}</td>

                                    <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>

                                    <td>
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge-status {{ $produk->status_publikasi }}">
                                            {{ ucfirst($produk->status_publikasi) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action">
                                            <a href="#edit-{{ $produk->id_produk }}">
                                                <button type="button" class="edit-button">
                                                    Edit
                                                </button>
                                            </a>

                                            <form
                                                action="{{ route('admin.produk.destroy', $produk->id_produk) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete-button">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <div id="edit-{{ $produk->id_produk }}" class="edit-form">
                                            <form
                                                action="{{ route('admin.produk.update', $produk->id_produk) }}"
                                                method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')

                                                <label>Nama Produk</label>
                                                <input type="text" name="nama_produk"
                                                    value="{{ $produk->nama_produk }}" required>

                                                <label>Harga</label>
                                                <input type="number" name="harga"
                                                    value="{{ $produk->harga }}"
                                                    min="0" step="0.01" required>

                                                <label>UMKM</label>
                                                <select name="id_umkm" required>
                                                    @foreach($umkms as $umkm)
                                                        <option value="{{ $umkm->id_umkm }}"
                                                            {{ $produk->id_umkm == $umkm->id_umkm ? 'selected' : '' }}>
                                                            {{ $umkm->nama_usaha }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <label>Kategori</label>
                                                <select name="id_kategori" required>
                                                    @foreach($kategoris as $kategori)
                                                        <option value="{{ $kategori->id_kategori }}"
                                                            {{ $produk->id_kategori == $kategori->id_kategori ? 'selected' : '' }}>
                                                            {{ $kategori->nama_kategori }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <label>Foto Produk Baru (Opsional)</label>
                                                <input type="file" name="foto_produk"
                                                    accept=".jpg,.jpeg,.png,.webp">

                                                <label>Deskripsi Singkat</label>
                                                <input type="text" name="deskripsi_singkat"
                                                    value="{{ $produk->deskripsi_singkat }}">

                                                <label>Deskripsi Lengkap</label>
                                                <textarea name="deskripsi_lengkap">{{ $produk->deskripsi_lengkap }}</textarea>

                                                <label>Status Publikasi</label>
                                                <select name="status_publikasi" required>
                                                    @foreach(['draft','aktif','dipublikasikan','nonaktif'] as $status)
                                                        <option value="{{ $status }}"
                                                            {{ $produk->status_publikasi == $status ? 'selected' : '' }}>
                                                            {{ ucfirst($status) }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="submit" class="primary-button">
                                                    Simpan Perubahan
                                                </button>

                                                <a href="{{ route('admin.produk.index') }}">Tutup</a>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">
                                        Belum ada produk. Silakan tambahkan produk pertama.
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
