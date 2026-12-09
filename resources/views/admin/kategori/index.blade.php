<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori | DesaMarket</title>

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
            min-width: 600px;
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
        }

        tbody tr {
            box-shadow: 0 2px 3px #0002;
        }

        .badge-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 700;
        }

        .aktif {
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
            margin-top: 10px;
            padding: 12px;
            background: #f5f7f1;
            border-radius: 8px;
            min-width: 220px;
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
            .sidebar {
                width: 175px;
            }

            .content {
                padding: 22px 15px;
            }
        }

        @media(max-width: 600px) {
            body { padding: 5px; }

            .dashboard { flex-direction: column; }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand { margin-bottom: 20px; }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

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
                <a href="{{ route('admin.kategori.index') }}" class="active">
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
                <div class="breadcrumb">ADMIN / KATEGORI</div>
                <div class="user">
                    ◉ &nbsp; {{ session('admin_nama', 'Administrator') }} &nbsp;⌄
                </div>
            </div>

            <h1>Data Kategori</h1>
            <p class="description">
                Kelola kategori produk UMKM yang ditampilkan di DesaMarket.
            </p>

            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <section class="panel">
                <h2>+ Tambah Kategori</h2>

                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">

                        <div class="field">
                            <label>Nama Kategori</label>
                            <input
                                type="text"
                                name="nama_kategori"
                                value="{{ old('nama_kategori') }}"
                                placeholder="Contoh: Makanan & Minuman"
                                required
                            >
                        </div>

                        <div class="field">
                            <label>Status Kategori</label>
                            <select name="status_aktif" required>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        <div class="field full">
                            <label>Deskripsi Kategori</label>
                            <textarea
                                name="deskripsi"
                                placeholder="Tuliskan deskripsi kategori..."
                            >{{ old('deskripsi') }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="primary-button">
                        Simpan Kategori
                    </button>
                </form>
            </section>

            <section class="panel">
                <h2>Daftar Kategori</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($kategoris as $index => $kategori)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td><strong>{{ $kategori->nama_kategori }}</strong></td>

                                    <td>{{ $kategori->deskripsi ?: '-' }}</td>

                                    <td>
                                        @if($kategori->status_aktif)
                                            <span class="badge-status aktif">Aktif</span>
                                        @else
                                            <span class="badge-status nonaktif">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action">
                                            <a href="#edit-{{ $kategori->id_kategori }}">
                                                <button type="button" class="edit-button">
                                                    Edit
                                                </button>
                                            </a>

                                            <form
                                                action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-button">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <div id="edit-{{ $kategori->id_kategori }}" class="edit-form">
                                            <form
                                                action="{{ route('admin.kategori.update', $kategori->id_kategori) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <label>Nama Kategori</label>
                                                <input
                                                    type="text"
                                                    name="nama_kategori"
                                                    value="{{ $kategori->nama_kategori }}"
                                                    required
                                                >

                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi">{{ $kategori->deskripsi }}</textarea>

                                                <label>Status</label>
                                                <select name="status_aktif" required>
                                                    <option value="1" {{ $kategori->status_aktif ? 'selected' : '' }}>
                                                        Aktif
                                                    </option>
                                                    <option value="0" {{ !$kategori->status_aktif ? 'selected' : '' }}>
                                                        Nonaktif
                                                    </option>
                                                </select>

                                                <button type="submit" class="primary-button">
                                                    Simpan Perubahan
                                                </button>
                                                <a href="{{ route('admin.kategori.index') }}">
                                                    Tutup
                                                </a>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada kategori. Silakan tambahkan kategori pertama.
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
