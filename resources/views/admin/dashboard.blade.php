<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | DesaMarket</title>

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
            min-height: 100vh;
        }

        .dashboard-frame {
            display: flex;
            min-height: 625px;
            background: white;
            border-radius: 0 0 45px 0;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,.13);
        }

        /* SIDEBAR */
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
            padding: 0 5px;
            margin-bottom: 65px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            background: #1c513a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            box-shadow: 0 2px 4px rgba(0,0,0,.2);
        }

        .brand-caption {
            font-size: 7px;
            color: #c5d9cb;
        }

        .menu-title {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .6px;
            color: #d3e1d7;
            margin: 0 8px 18px;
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
            text-decoration: none;
            color: #f3f7f3;
            font-size: 10px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #367A58;
        }

        .menu-icon {
            width: 15px;
            text-align: center;
            font-size: 13px;
        }

        .logout {
            margin-top: auto;
        }

        .logout button {
            background: transparent;
            color: white;
            border: 0;
            cursor: pointer;
            font-size: 10px;
            font-weight: 600;
            padding: 10px 12px;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 28px 30px 25px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .breadcrumb {
            font-size: 9px;
            color: #64766a;
            font-weight: 750;
            letter-spacing: .7px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f5f7f1;
            border: 1px solid #e1e6df;
            border-radius: 7px;
            padding: 8px 13px;
            min-width: 180px;
            box-shadow: 0 1px 4px rgba(0,0,0,.12);
            font-size: 9px;
            font-weight: 650;
        }

        .user-avatar {
            width: 29px;
            height: 29px;
            border-radius: 50%;
            background: #e8f1e8;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #245C43;
            font-weight: 800;
        }

        .welcome {
            font-size: 23px;
            margin-bottom: 25px;
            color: #293b31;
        }

        /* STAT CARDS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 25px;
        }

        .stat-card {
            min-height: 100px;
            border: 1px solid #e1e6df;
            border-radius: 13px;
            padding: 18px 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 3px rgba(0,0,0,.2);
            background: #fff;
        }

        .stat-icon {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #eaf2e9;
            color: #245C43;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 3px rgba(0,0,0,.18);
            font-size: 14px;
        }

        .stat-label {
            font-size: 9px;
            color: #68786e;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 22px;
            font-weight: 750;
            color: #293b31;
        }

        /* PRODUCT TABLE */
        .product-panel {
            border: 1px solid #e3e8e1;
            border-radius: 28px;
            padding: 20px 20px 18px;
            box-shadow: 0 2px 3px rgba(0,0,0,.17);
            background: white;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .panel-heading h3 {
            font-size: 15px;
            color: #293b31;
        }

        .add-button {
            display: inline-block;
            text-decoration: none;
            text-align: center;
            background: #245C43;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 11px 19px;
            font-size: 9px;
            font-weight: 700;
            box-shadow: 0 2px 4px rgba(0,0,0,.2);
            cursor: pointer;
        }

        .add-button:hover {
            background: #367A58;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            font-size: 9px;
            min-width: 570px;
        }

        thead th {
            background: #f5f7f1;
            padding: 13px 12px;
            text-align: left;
            color: #65766b;
            font-size: 8px;
            border-top: 1px solid #e1e6df;
            border-bottom: 1px solid #e1e6df;
        }

        thead th:first-child {
            border-radius: 6px 0 0 6px;
        }

        thead th:last-child {
            border-radius: 0 6px 6px 0;
        }

        tbody td {
            padding: 15px 12px;
            background: #fff;
            border-top: 1px solid #e4e8e3;
            border-bottom: 1px solid #e4e8e3;
            color: #43564a;
        }

        tbody tr {
            box-shadow: 0 2px 3px rgba(0,0,0,.13);
        }

        tbody td:first-child {
            border-radius: 6px 0 0 6px;
        }

        tbody td:last-child {
            border-radius: 0 6px 6px 0;
        }

        .product-name {
            font-weight: 700;
            color: #293b31;
        }

        .status {
            display: inline-block;
            min-width: 55px;
            text-align: center;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 8px;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(0,0,0,.15);
        }

        .status-aktif,
        .status-dipublikasikan {
            background: #e8f2e8;
            color: #286143;
        }

        .status-draft {
            background: #f8efd9;
            color: #98702d;
        }

        .status-nonaktif {
            background: #f8e6e3;
            color: #a74b40;
        }

        .action-text {
            color: #245C43;
            font-weight: 700;
            white-space: nowrap;
        }

        .dashboard-edit-link {
            color: #245C43;
            text-decoration: none;
            font-weight: 700;
        }

        .dashboard-delete-form {
            display: inline;
        }

        .dashboard-delete-button {
            background: none;
            border: none;
            color: #a74b40;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .bottom-info {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 16px;
        }

        .manage-button {
            display: inline-block;
            text-decoration: none;
            text-align: center;
            border: 0;
            border-radius: 6px;
            padding: 12px 22px;
            background: #f4ebdd;
            color: #245C43;
            font-size: 9px;
            font-weight: 750;
            box-shadow: 0 1px 3px rgba(0,0,0,.13);
            cursor: pointer;
        }

        .manage-button:hover {
            background: #eadcc8;
        }

        .bottom-info p {
            font-size: 8px;
            color: #758177;
        }

        .empty-row {
            text-align: center;
            padding: 25px;
            color: #7b887e;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 175px;
                padding: 25px 12px;
            }

            .main-content {
                padding: 22px 17px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 5px;
            }

            .dashboard-frame {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .brand {
                margin-bottom: 18px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .menu-title {
                margin-bottom: 8px;
            }

            .logout {
                margin-top: 10px;
            }

            .main-content {
                padding: 20px 12px;
            }

            .welcome {
                font-size: 19px;
            }

            .stats {
                gap: 9px;
            }

            .stat-card {
                padding: 12px 8px;
                gap: 8px;
            }

            .stat-icon {
                width: 30px;
                height: 30px;
            }

            .stat-number {
                font-size: 18px;
            }

            .product-panel {
                padding: 15px 10px;
            }

            .bottom-info {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-frame">

        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">✦</div>
                <div class="brand-caption">PASAR PRODUK LOKAL</div>
            </div>

            <div class="menu-title">MENU ADMIN</div>

            <nav class="menu">

                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">▦</span>
                    Dashboard
                </a>

                <a href="{{ route('admin.umkm.index') }}"
                   class="{{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}">
                    <span class="menu-icon">♟</span>
                    Data UMKM
                </a>

                <a href="{{ route('admin.kategori.index') }}"
                   class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <span class="menu-icon">◆</span>
                    Kategori
                </a>

                <a href="{{ route('admin.produk.index') }}"
                   class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                    <span class="menu-icon">▣</span>
                    Produk
                </a>

               <a href="{{ route('admin.informasi.index') }}"
   class="{{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
    <span class="menu-icon">⚙</span>
    Informasi Website
</a>

            </nav>

            <form action="{{ route('admin.logout') }}" method="POST" class="logout">
                @csrf
                <button type="submit">↪ &nbsp; Logout</button>
            </form>

        </aside>

        <main class="main-content">

            <div class="topbar">
                <div class="breadcrumb">ADMIN / DASHBOARD</div>

                <div class="user-box">
                    <div class="user-avatar">A</div>
                    <span>{{ $namaAdmin ?? 'Administrator' }} &nbsp;⌄</span>
                </div>
            </div>

            <h1 class="welcome">
                Selamat datang, {{ $namaAdmin ?? 'Admin' }}
            </h1>

            <section class="stats">

                <div class="stat-card">
                    <div class="stat-icon">♟</div>
                    <div>
                        <div class="stat-label">Total UMKM</div>
                        <div class="stat-number">{{ $jumlahUmkm }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">▣</div>
                    <div>
                        <div class="stat-label">Total Produk</div>
                        <div class="stat-number">{{ $jumlahProduk }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">◆</div>
                    <div>
                        <div class="stat-label">Kategori</div>
                        <div class="stat-number">{{ $jumlahKategori }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">◷</div>
                    <div>
                        <div class="stat-label">Draft / Nonaktif</div>
                        <div class="stat-number">{{ $jumlahDraftNonaktif }}</div>
                    </div>
                </div>

            </section>

            <section class="product-panel">

                <div class="panel-heading">
                    <h3>Produk Terbaru</h3>

                    <a href="{{ route('admin.produk.create') }}" class="add-button">
                        + Tambah Produk
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($produkTerbaru as $index => $produk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td class="product-name">
                                        {{ $produk->nama_produk }}
                                    </td>

                                    <td>
                                        {{ $produk->kategori->nama_kategori ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="status status-{{ $produk->status_publikasi }}">
                                            {{ ucfirst($produk->status_publikasi) }}
                                        </span>
                                    </td>

                                    <td class="action-text">

                                        <a href="{{ route('admin.produk.edit', $produk->id_produk) }}"
                                           class="dashboard-edit-link">
                                            Edit
                                        </a>

                                        &nbsp; | &nbsp;

                                        <form action="{{ route('admin.produk.destroy', $produk->id_produk) }}"
                                              method="POST"
                                              class="dashboard-delete-form"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="dashboard-delete-button">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="empty-row">
                                        Belum ada produk yang ditambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bottom-info">

                    <a href="{{ route('admin.umkm.index') }}" class="manage-button">
                        Kelola Data UMKM
                    </a>

                    <p>
                        Ringkasan data diperbarui sesuai data yang dimasukkan admin.
                    </p>

                </div>

            </section>

        </main>

    </div>

</body>
</html>
