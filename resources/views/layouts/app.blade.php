
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Library Universitas Prabumulih') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #101d3a;
            --navy-light: #19396c;
            --gold: #d8bd83;
            --surface: #f3f5fa;
        }

        [x-cloak] {
            display: none !important;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
        }

        .app-main {
            min-height: 100vh;
            margin-left: 260px;
            padding: 28px;
        }

        @media (max-width: 767px) {
            .app-main {
                margin-left: 0;
                padding: 76px 16px 24px;
            }
        }
    </style>
</head>

<body>
    @include('layouts.navigation')

    <main class="app-main">
        @yield('content')
    </main>
</body>
</html>
