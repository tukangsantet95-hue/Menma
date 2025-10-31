<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Portfolio Astronomi'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        /* Main content */
        main {
            min-height: calc(100vh - 80px);
            padding: 50px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        /* RESET & BASE STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* Kombinasi background kustom */
            background: linear-gradient(100deg, #0a0a0a, #1a1a2e, #16213e);
            color: #fff;
            font-family: 'Arial', sans-serif;
            overflow-x: hidden;
            /* **PENTING: Timpa class bg-gray-100 dari Kode Pertama** */
        }

        /* Animated stars background */
        .stars {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1; /* Pastikan di belakang konten */
        }

        .star {
            position: absolute;
            background: #ffffff;
            border-radius: 50%;
            animation: twinkle 3s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.2); }
        }

        /* Custom Navigation (Jika menggunakan navigation Blade terpisah, pastikan gayanya kompatibel) */
        /* Gaya Logo dan Judul (Dapat digunakan di komponen Navigasi) */
        .logo-title { 
            font-size: 1.8em;
            font-weight: bold;
            background: linear-gradient(45deg, #64b5f6, #9c27b0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Shared styles untuk Judul Utama */
        .page-header-title h1 {
            font-size: 4em;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #64b5f6, #9c27b0, #e91e63);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { filter: brightness(1); }
            to { filter: brightness(1.3); }
        }

        /* Jika menggunakan button kustom */
        .cta-button {
            padding: 15px 30px;
            background: linear-gradient(45deg, #64b5f6, #9c27b0);
            border: none;
            border-radius: 50px;
            color: white;
            font-size: 1.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 25px rgba(100, 181, 246, 0.4);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .page-header-title h1 {
                font-size: 2.5em;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="stars" id="stars"></div>

    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-transparent shadow-none border-b border-gray-700">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 page-header-title">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <nav>
    <div class="nav-container">
        <div class="logo">🌌 AstroPortfolio</div>
        <ul class="nav-menu">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda & Profil</a></li>
            <li><a href="{{ route('activities.contact') }}" class="{{ request()->routeIs('activities.contact') ? 'active' : '' }}">Kontak</a></li>
            <li><a href="{{ route('aktivitas.index') }}" class="{{ request()->routeIs('aktivitas.index') ? 'active' : '' }}">Aktivitas</a></li>
            <li>
    <a href="{{ route('aktivitas.crud.list') }}" 
       class="{{ request()->routeIs('aktivitas.crud.list') || request()->routeIs('aktivitas.index') ? 'active' : '' }}">
        Tabel Aktivitas
    </a>
</li>
        </ul>
    </div>
</nav>

        <main class="p-4">
            @if(session('success'))
                <div class="bg-green-700 text-white p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Generate animated stars
        function createStars() {
            const starsContainer = document.getElementById('stars');
            // Menambah jumlah bintang agar terlihat lebih penuh
            const numberOfStars = 150; 
            
            for (let i = 0; i < numberOfStars; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.width = Math.random() * 3 + 1 + 'px';
                star.style.height = star.style.width;
                star.style.animationDelay = Math.random() * 3 + 's';
                starsContainer.appendChild(star);
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            createStars();
        });
    </script>
    @stack('scripts')
</body>
</html>
