<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - DesaMarket</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f7f2;
            color: #26352b;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        .header {
            margin-bottom: 25px;
            border-bottom: 1px solid #e5eae4;
            padding-bottom: 18px;
        }

        .header h2 {
            margin: 0 0 8px;
            color: #245c38;
        }

        .header p {
            margin: 0;
            color: #718075;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5ddd5;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #398451;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            background: #ffebee;
            color: #b71c1c;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-save {
            background: #287443;
            color: white;
        }

        .btn-back {
            background: #e8eee9;
            color: #334b39;
        }

        .btn:hover {
            opacity: .9;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Tambah Produk</h2>
        <p>Tambahkan produk UMKM ke dalam katalog DesaMarket.</p>
    </div>

    @if(session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.produk.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label for="id_umkm">Pemilik UMKM *</label>

            <select name="id_umkm" id="id_umkm" required>
                <option value="">-- Pilih UMKM --</option>

                @foreach($umkms as $umkm)
                    <option value="{{ $umkm->id_umkm }}"
                        {{ old('id_umkm') == $umkm->id_umkm ? 'selected' : '' }}>
                        {{ $umkm->nama_usaha }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="id_kategori">Kategori Produk *</label>

            <select name="id_kategori" id="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id_kategori }}"
                        {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="nama_produk">Nama Produk *</label>
            <input type="text"
                   name="nama_produk"
                   id="nama_produk"
                   value="{{ old('nama_produk') }}"
                   maxlength="150"
                   required
                   placeholder="Masukkan nama produk">
        </div>

        <div class="form-group">
            <label for="harga">Harga Produk (Rp) *</label>
            <input type="number"
                   name="harga"
                   id="harga"
                   value="{{ old('harga') }}"
                   min="0"
                   step="any"
                   required
                   placeholder="Contoh: 15000">
        </div>

        <div class="form-group">
            <label for="foto_produk">Foto Produk</label>
            <input type="file"
                   name="foto_produk"
                   id="foto_produk"
                   accept=".jpg,.jpeg,.png,.webp">
            <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
        </div>

        <div class="form-group">
            <label for="deskripsi_singkat">Deskripsi Singkat</label>
            <input type="text"
                   name="deskripsi_singkat"
                   id="deskripsi_singkat"
                   value="{{ old('deskripsi_singkat') }}"
                   maxlength="255"
                   placeholder="Deskripsi singkat produk">
        </div>

        <div class="form-group">
            <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
            <textarea name="deskripsi_lengkap"
                      id="deskripsi_lengkap"
                      placeholder="Jelaskan detail produk">{{ old('deskripsi_lengkap') }}</textarea>
        </div>

        <div class="form-group">
            <label for="status_publikasi">Status Publikasi *</label>

            <select name="status_publikasi" id="status_publikasi" required>
                <option value="draft"
                    {{ old('status_publikasi', 'draft') == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>

                <option value="aktif"
                    {{ old('status_publikasi') == 'aktif' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="dipublikasikan"
                    {{ old('status_publikasi') == 'dipublikasikan' ? 'selected' : '' }}>
                    Dipublikasikan
                </option>

                <option value="nonaktif"
                    {{ old('status_publikasi') == 'nonaktif' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-save">
                Simpan Produk
            </button>

            <a href="{{ route('admin.produk.index') }}"
               class="btn btn-back">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>
