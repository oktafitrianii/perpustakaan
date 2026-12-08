
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perpustakaan Digital Universitas Prabumulih') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* Warna utama */
            --navy: #10264d;
            --navy-dark: #091a36;
            --navy-light: #183d73;
            --blue: #2864ad;
            --blue-soft: #eaf2ff;

            /* Aksen emas */
            --gold: #e3bd68;
            --gold-light: #f5dfa1;
            --gold-dark: #bd9140;

            /* Warna konten */
            --surface: #f2f6fd;
            --white: #ffffff;
            --text: #172b4d;
            --text-muted: #74839b;
            --border: #e5ebf4;

            /* Efek */
            --shadow-sm: 0 3px 12px rgba(16, 38, 77, .06);
            --shadow-md: 0 8px 24px rgba(16, 38, 77, .09);
            --shadow-lg: 0 14px 35px rgba(16, 38, 77, .13);

            --sidebar-width: 260px;
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 22px;
        }

        * {
            box-sizing: border-box;
        }

        [x-cloak] {
            display: none !important;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--text);
            background: var(--surface);
            overflow-x: hidden;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        img {
            max-width: 100%;
        }

        a {
            text-decoration: none;
        }

        /* Area konten utama */
        .app-main {
            min-height: 100vh;
            width: calc(100% - var(--sidebar-width));
            margin-left: var(--sidebar-width);
            padding: 28px;
            transition: margin .25s ease, width .25s ease;
        }

        /* Kontainer konten */
        .page-container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
        }

        /* Judul halaman */
        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            margin: 0 0 6px;
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
            line-height: 1.3;
        }

        .page-heading p {
            margin: 0;
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        /* Kartu umum */
        .app-card {
            min-width: 0;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }

        /* Tabel responsif */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: var(--radius-md);
        }

        .table-responsive table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        /* Gambar sampul buku */
        .book-cover {
            width: 100%;
            aspect-ratio: 3 / 4;
            object-fit: cover;
            display: block;
            border-radius: 10px;
            background: var(--blue-soft);
        }

        /* Tampilan tablet */
        @media (max-width: 1024px) {
            .app-main {
                padding: 22px;
            }

            .page-heading h1 {
                font-size: 23px;
            }
        }

        /* Tampilan ponsel */
        @media (max-width: 767px) {
            body {
                font-size: 13px;
            }

            .app-main {
                width: 100%;
                margin-left: 0;
                min-height: 100vh;
                padding: 76px 14px 24px;
            }

            .page-container {
                width: 100%;
            }

            .page-heading {
                margin-bottom: 17px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .page-heading p {
                font-size: 12px;
            }

            .app-card {
                border-radius: 13px;
            }

            .table-responsive {
                border-radius: 12px;
            }
        }

        /* Ponsel layar kecil */
        @media (max-width: 380px) {
            .app-main {
                padding-left: 11px;
                padding-right: 11px;
            }

            .page-heading h1 {
                font-size: 19px;
            }
        }

        /* Mengurangi animasi untuk pengguna yang mengaturnya */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    @include('layouts.navigation')

    <main class="app-main">
        <div class="page-container">
            @yield('content')
        </div>
    </main>
</body>
</html>