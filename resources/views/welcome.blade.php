<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pengaduan - Disperinaker Kendal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: #1e40af;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #1e3a8a;
        }

        .card-clean {
            transition: all 0.3s ease;
        }
        .card-clean:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .section-title-line {
            width: 80px;
            height: 4px;
            background: #1e40af;
            margin: 16px auto;
            border-radius: 4px;
        }

        /* HERO — terang, tidak ngeblok */
        .hero-section {
            background: #f0f5ff;
            border-bottom: 1px solid #dde8fb;
            padding: 120px 0 96px;
        }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 28px;
        }
        .hero-chip-dot {
            width: 7px; height: 7px;
            background: #3b82f6;
            border-radius: 50%;
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.6rem);
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: -0.025em;
            margin-bottom: 20px;
        }
        .hero-title span { color: #1d4ed8; }

        .hero-desc {
            font-size: 15px;
            color: #64748b;
            line-height: 1.8;
            max-width: 600px;
            margin-bottom: 36px;
        }

        .btn-hero-main {
            display: inline-block;
            background: #1d4ed8;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            padding: 13px 28px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 2px 12px rgba(29,78,216,0.22);
        }
        .btn-hero-main:hover {
            background: #1e40af;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(29,78,216,0.3);
        }

        .btn-hero-outline {
            display: inline-block;
            background: #fff;
            color: #374151;
            font-weight: 500;
            font-size: 14px;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid #d1d5db;
            transition: all 0.2s;
        }
        .btn-hero-outline:hover {
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        .hero-visual-box {
            background: #fff;
            border: 1px solid #dde8fb;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 24px rgba(37,99,235,0.07);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* DROPDOWN */
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 8px;
            z-index: 1;
            margin-top: 8px;
        }
        .dropdown-content.show { display: block; }
        .dropdown-content a {
            color: #374151;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: 0.2s;
        }
        .dropdown-content a:hover { background-color: #f3f4f6; }
        .dropdown-content a:first-child { border-radius: 8px 8px 0 0; }
        .dropdown-content a:last-child  { border-radius: 0 0 8px 8px; }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- NAVBAR -->
    <nav class="fixed w-full z-50 top-0 bg-white shadow-sm border-b">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center">
                        <img src="{{ asset('images/logo-disperinaker.jpg') }}" 
                            alt="Logo Disperinaker"
                            class="w-11 h-11 object-contain">
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">DISPERINAKER</h1>
                        <p class="text-xs text-gray-500">Kabupaten Kendal</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-6">

                        <!-- DROPDOWN INFORMASI -->
                        <div class="relative inline-block text-left">
                            <button id="dropdownButton" type="button" class="flex items-center gap-1 text-sm font-medium text-gray-700 hover:text-blue-700 focus:outline-none">
                                Informasi
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 ring-1 ring-black ring-opacity-5">
                                <div class="py-1">
                                    <a href="{{ route('faq') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">FAQ</a>
                                    <a href="{{ route('how-it-works') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Alur Kerja Sistem</a>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const button = document.getElementById('dropdownButton');
                                const menu = document.getElementById('dropdownMenu');
                                button.addEventListener('click', function(e) {
                                    e.stopPropagation();
                                    menu.classList.toggle('hidden');
                                });
                                document.addEventListener('click', function(e) {
                                    if (!button.contains(e.target) && !menu.contains(e.target)) {
                                        menu.classList.add('hidden');
                                    }
                                });
                            });
                        </script>

                        <div class="flex items-center gap-4">
                            @guest
                                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-700">
                                    Masuk
                                </a>
                                <a href="{{ route('register') }}" 
                                   class="px-5 py-2 text-sm font-semibold text-white rounded-md btn-primary">
                                    Daftar
                                </a>
                            @else
                                <div class="dropdown">
                                    <button id="userDropdownButton" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-700 rounded-md hover:bg-gray-100">
                                        <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                        <span>{{ Auth::user()->name }}</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    
                                    <div id="userDropdownMenu" class="dropdown-content">
                                        <div style="padding: 12px 16px; border-bottom: 1px solid #e5e7eb;">
                                            <p style="font-size: 0.875rem; font-weight: 600; color: #111827;">{{ Auth::user()->name }}</p>
                                            <p style="font-size: 0.75rem; color: #6b7280;">{{ Auth::user()->email }}</p>
                                        </div>
                                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                                           class="flex items-center gap-2 text-red-600 hover:bg-red-50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            Keluar
                                        </a>
                                    </div>
                                </div>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const userButton = document.getElementById('userDropdownButton');
                                        const userMenu = document.getElementById('userDropdownMenu');
                                        if (userButton && userMenu) {
                                            userButton.addEventListener('click', function(e) {
                                                e.stopPropagation();
                                                userMenu.classList.toggle('show');
                                            });
                                            document.addEventListener('click', function(e) {
                                                if (!userButton.contains(e.target) && !userMenu.contains(e.target)) {
                                                    userMenu.classList.remove('show');
                                                }
                                            });
                                        }
                                    });
                                </script>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO — terang, tengah -->
    <section class="hero-section">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-4xl mx-auto">

                <div class="hero-chip" style="display:inline-flex;">
                    <div class="hero-chip-dot"></div>
                    Sistem Pengaduan Hubungan Industrial
                </div>

                <h2 class="hero-title">
                    Sistem Pengaduan <span>Ketenagakerjaan</span> Kabupaten Kendal
                </h2>

                <p class="hero-desc" style="margin-left:auto; margin-right:auto;">
                    Layanan pengaduan resmi yang diperuntukkan bagi pekerja dan pelaku industri 
                    dalam menyampaikan permasalahan hubungan kerja, hak tenaga kerja, 
                    dan kondisi ketenagakerjaan di Kabupaten Kendal.
                </p>

                <div class="flex flex-wrap gap-3 justify-center">
                    @auth
                        <a href="{{ route('pengaduan.create') }}" class="btn-hero-main">
                            Buat Pengaduan
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-hero-main">
                            Mulai Mengadu
                        </a>
                    @endauth
                    
                    <a href="#features" class="btn-hero-outline">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section id="features" class="py-24 bg-gray-50">
        <div class="container mx-auto px-6 text-center">

            <h3 class="text-4xl font-bold text-gray-900">
                Layanan Pengaduan Online
            </h3>

            <div class="section-title-line"></div>

            <p class="text-gray-600 mb-16 max-w-2xl mx-auto">
                Platform ini memberikan kemudahan dalam penyampaian pengaduan 
                dengan proses yang jelas dan terarah.
            </p>

            <div class="grid md:grid-cols-3 gap-8">
                
                <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 card-clean text-left">
                    <h4 class="text-xl font-semibold mb-3 text-blue-800">Pengaduan Secara Online</h4>
                    <p class="text-gray-600">
                        Pengaduan dapat diajukan kapan saja melalui sistem.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 card-clean text-left">
                    <h4 class="text-xl font-semibold mb-3 text-blue-800">Penanganan Terstruktur</h4>
                    <p class="text-gray-600">
                        Setiap laporan ditangani sesuai alur dan prosedur yang berlaku.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 card-clean text-left">
                    <h4 class="text-xl font-semibold mb-3 text-blue-800">Pemantauan Status</h4>
                    <p class="text-gray-600">
                        Pantau perkembangan pengaduan Anda secara real-time melalui sistem.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-gray-400 py-14">
        <div class="container mx-auto px-6 text-center">
            <h5 class="text-white text-lg font-semibold mb-4">
                Dinas Perindustrian dan Tenaga Kerja Kabupaten Kendal
            </h5>
            <p class="text-sm mb-6">
                Jl. Raya Soekarno-Hatta No. 62, Kendal, Jawa Tengah<br>
                <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="5f363139301f3b362c2f3a2d36313e343a2d71343a313b3e33343e3d71383071363b">[email&#160;protected]</a> | (0294) 381275
            </p>
            <div class="border-t border-slate-800 pt-6 text-sm">
                © {{ date('Y') }} DISPERIN