<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - DesaMarket</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #e8e8e8;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .main-container {
            width: 85%;
            max-width: 1200px;
            min-height: 500px;
            display: grid;
            grid-template-columns: 38% 62%;
            background: #f5f7f1;
            border: 1px solid #d1d1d1;
            box-shadow: 0 2px 4px rgba(0,0,0,.15);
            position: relative;
            overflow: hidden;
        }

        /* PANEL KIRI */
        .left-panel {
            background: #245C43;
            color: white;
            padding: 55px;
            position: relative;
            display: flex;
            flex-direction: column;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            position: relative;
            z-index: 3;
        }

        .brand-icon {
            width: 35px;
            height: 35px;
            background: #1d513b;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #f4ebdd;
            font-size: 19px;
            box-shadow: 0 2px 5px rgba(0,0,0,.2);
        }

        .brand-caption {
            font-size: 7px;
            color: #c1d4c8;
            font-weight: 600;
        }

        .left-content {
            position: relative;
            z-index: 2;
            margin-top: 85px;
        }

        .left-content h1 {
            font-size: 22px;
            line-height: 1.3;
            font-weight: 750;
            max-width: 300px;
            margin-bottom: 35px;
        }

        .left-content p {
            font-size: 10px;
            line-height: 1.5;
            color: #e1ebe4;
            max-width: 270px;
        }

        .left-footer {
            margin-top: auto;
            margin-bottom: 0;
            font-size: 6px;
            font-weight: 700;
            letter-spacing: .5px;
            position: relative;
            z-index: 2;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: #367A58;
            z-index: 1;
            box-shadow: 0 2px 4px rgba(0,0,0,.15);
        }

        .circle-top {
            width: 160px;
            height: 160px;
            right: -23px;
            top: 43px;
        }

        .circle-bottom {
            width: 180px;
            height: 180px;
            left: -55px;
            bottom: -54px;
        }

        /* PANEL KANAN */
        .right-panel {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px;
            background: #f5f7f1;
        }

        .login-card {
            width: 100%;
            max-width: 365px;
            min-height: 365px;
            background: #fff;
            border: 1px solid #e4e9e3;
            border-radius: 45px;
            box-shadow: 0 2px 3px rgba(0,0,0,.25);
            padding: 35px 65px 25px;
            text-align: center;
        }

        .login-icon {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #eaf2e9;
            color: #245C43;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            margin: 0 auto 14px;
            box-shadow: 0 2px 3px rgba(0,0,0,.2);
        }

        .login-card h2 {
            color: #293a31;
            font-size: 20px;
            margin-bottom: 9px;
        }

        .subtitle {
            font-size: 8px;
            color: #748078;
            margin-bottom: 30px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 7px;
            font-weight: 700;
            color: #34453b;
            margin: 0 0 7px 2px;
        }

        .form-group input {
            width: 100%;
            height: 34px;
            border: 1px solid #dce3dc;
            border-radius: 6px;
            background: #f5f7f1;
            padding: 0 12px;
            font-size: 8px;
            color: #34453b;
            outline: none;
            box-shadow: 0 1px 3px rgba(0,0,0,.2);
        }

        .form-group input:focus {
            border-color: #367A58;
        }

        .login-button {
            width: 100%;
            height: 34px;
            background: #245C43;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 8px;
            font-weight: 750;
            cursor: pointer;
            margin-top: 1px;
            box-shadow: 0 2px 3px rgba(0,0,0,.2);
            transition: .2s;
        }

        .login-button:hover {
            background: #367A58;
        }

        .login-note {
            margin-top: 10px;
            font-size: 6px;
            color: #78847c;
        }

        .error-message {
            background: #fff0ed;
            border: 1px solid #f0c9c1;
            color: #b33b2e;
            padding: 8px;
            font-size: 10px;
            border-radius: 5px;
            margin-bottom: 12px;
            text-align: left;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            body {
                padding: 15px;
            }

            .main-container {
                width: 100%;
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 300px;
                padding: 35px;
            }

            .left-content {
                margin-top: 45px;
            }

            .left-content h1 {
                font-size: 24px;
            }

            .left-footer {
                margin-top: 35px;
            }

            .right-panel {
                padding: 30px 15px;
            }

            .login-card {
                max-width: 400px;
                padding: 35px 30px;
            }

            .circle-top {
                right: -35px;
            }
        }
    </style>
</head>

<body>

<div class="main-container">

    <section class="left-panel">

        <div class="brand">
            <div class="brand-icon">✦</div>
            <div class="brand-caption">PASAR PRODUK LOKAL</div>
        </div>

        <div class="circle circle-top"></div>
        <div class="circle circle-bottom"></div>

        <div class="left-content">
            <h1>Kelola produk lokal<br>dengan lebih mudah.</h1>
            <p>
                Halaman khusus admin untuk mengelola
                UMKM, kategori, dan publikasi produk.
            </p>
        </div>

        <div class="left-footer">
            DESAMARKET &nbsp; • &nbsp; ADMIN AREA
        </div>

    </section>

    <section class="right-panel">

        <div class="login-card">

            <div class="login-icon">✦</div>

            <h2>Login Admin</h2>
            <p class="subtitle">Masuk untuk mengelola DesaMarket</p>

            @if(session('error'))
                <div class="error-message">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="username">Username / Email</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="admin@desamarket.id"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••••••"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    MASUK &nbsp; →
                </button>
            </form>

            <p class="login-note">
                Halaman ini khusus admin. Pengunjung tidak perlu login.
            </p>

        </div>

    </section>

</div>

</body>
</html>
