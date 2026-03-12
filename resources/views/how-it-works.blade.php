<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Kerja Sistem - Disperinaker Kendal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .section-title-line {
            width: 80px;
            height: 4px;
            background: #1e40af;
            margin: 16px auto;
            border-radius: 4px;
        }

        .step-card {
            transition: all 0.3s ease;
        }

        .step-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

<!-- NAVBAR -->
<nav class="fixed w-full z-50 top-0 bg-white shadow-sm border-b">
    <div class="container mx-auto px-6 py-4">
        <div class="flex justify-between items-center">
            
            <!-- Logo dan Judul (Kiri) -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 flex items-center justify-center">
                    <img src="{{ asset('images/logo-disperinaker.jpg') }}" 
                        alt="Logo Disperinaker"
                        class="w-11 h-11 object-contain">
                </div>
                <div>
                    <h1 class="text-lg font-bold text-gray-900">DISPERINAKER</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kendal</p>
                </div>
            </a>

            <!-- Tombol Kembali (Kanan) -->
            <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-blue-700">
                ← Kembali ke Beranda
            </a>

        </div>
    </div>
</nav>
    <!-- HERO -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-blue-900 to-blue-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Cara Kerja Sistem Pengaduan
            </h2>
            <p class="text-lg text-blue-100 max-w-2xl mx-auto">
                Ikuti 4 langkah mudah untuk menyampaikan pengaduan ketenagakerjaan Anda
            </p>
        </div>
    </section>

    <!-- STEPS -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">

            <div class="max-w-6xl mx-auto space-y-16">
                
                <!-- Step 1 -->
                <div class="step-card bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                    <div class="md:flex">
                        <div class="md:w-1/3 bg-gradient-to-br from-blue-800 to-blue-600 p-12 flex items-center justify-center">
                            <div class="text-center text-white">
                                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span class="text-5xl font-bold">1</span>
                                </div>
                                <h3 class="text-2xl font-bold">Daftar/Login</h3>
                            </div>
                        </div>
                        <div class="md:w-2/3 p-8 md:p-12">
                            <h4 class="text-xl font-semibold mb-4 text-gray-900">Buat Akun atau Masuk ke Sistem</h4>
                            <p class="text-gray-600 mb-4">
                                Untuk memulai, Anda perlu memiliki akun terlebih dahulu. Jika belum punya akun, klik tombol <strong>"Daftar"</strong> dan isi formulir registrasi dengan data diri Anda.
                            </p>
                            <ul class="space-y-2 text-gray-600">
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-800 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Isi nama lengkap, email, dan password
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-800 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Verifikasi email Anda (jika diperlukan)
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-800 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Login menggunakan email dan password yang sudah didaftarkan
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="step-card bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                    <div class="md:flex md:flex-row-reverse">
                        <div class="md:w-1/3 bg-gradient-to-br from-blue-700 to-blue-500 p-12 flex items-center justify-center">
                            <div class="text-center text-white">
                                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span class="text-5xl font-bold">2</span>
                                </div>
                                <h3 class="text-2xl font-bold">Isi Formulir</h3>
                            </div>
                        </div>
                        <div class="md:w-2/3 p-8 md:p-12">
                            <h4 class="text-xl font-semibold mb-4 text-gray-900">Lengkapi Formulir Pengaduan</h4>
                            <p class="text-gray-600 mb-4">
                                Setelah login, klik tombol <strong>"Buat Pengaduan"</strong> dan isi formulir dengan lengkap dan jelas.
                            </p>
                            <ul class="space-y-2 text-gray-600">
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Isi data diri (nama, alamat, no. telepon)
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Tulis nama perusahaan/tempat kerja
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Jelaskan kronologi dan detail permasalahan dengan jelas
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="step-card bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                    <div class="md:flex">
                        <div class="md:w-1/3 bg-gradient-to-br from-blue-600 to-blue-400 p-12 flex items-center justify-center">
                            <div class="text-center text-white">
                                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span class="text-5xl font-bold">3</span>
                                </div>
                                <h3 class="text-2xl font-bold">Upload Bukti</h3>
                            </div>
                        </div>
                        <div class="md:w-2/3 p-8 md:p-12">
                            <h4 class="text-xl font-semibold mb-4 text-gray-900">Lampirkan Bukti Pendukung</h4>
                            <p class="text-gray-600 mb-4">
                                Upload dokumen atau foto yang mendukung pengaduan Anda. Bukti yang kuat akan mempercepat proses penanganan.
                            </p>
                            <ul class="space-y-2 text-gray-600">
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Format yang didukung: JPG, PNG, PDF
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Maksimal ukuran file: 5 MB
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Pastikan dokumen terlihat jelas dan terbaca
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="step-card bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                    <div class="md:flex md:flex-row-reverse">
                        <div class="md:w-1/3 bg-gradient-to-br from-purple-600 to-purple-400 p-12 flex items-center justify-center">
                            <div class="text-center text-white">
                                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span class="text-5xl font-bold">4</span>
                                </div>
                                <h3 class="text-2xl font-bold">Ditindaklanjuti</h3>
                            </div>
                        </div>
                        <div class="md:w-2/3 p-8 md:p-12">
                            <h4 class="text-xl font-semibold mb-4 text-gray-900">Tim Kami Akan Menindaklanjuti</h4>
                            <p class="text-gray-600 mb-4">
                                Tim Disperinaker Kendal akan memproses dan menindaklanjuti pengaduan Anda sesuai dengan prosedur yang berlaku. Anda akan menerima notifikasi melalui sistem dan email mengenai hasil penanganan pengaduan.
                            </p>
                            <ul class="space-y-2 text-gray-600">
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Verifikasi data dan bukti pendukung
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Mediasi antara pekerja dan perusahaan
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Notifikasi hasil akan dikirim ke sistem dan email Anda
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Pengaduan ditindaklanjuti atau ditolak dengan alasan yang jelas
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            <!-- CTA -->
            <div class="text-center mt-16">
                <p class="text-gray-600 mb-6 text-lg">Siap untuk membuat pengaduan?</p>
                @auth
                    <a href="{{ route('pengaduan.create') }}" class="inline-block px-10 py-4 bg-blue-800 text-white font-semibold rounded-md hover:bg-blue-900 transition shadow-lg">
                        Buat Pengaduan Sekarang
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block px-10 py-4 bg-blue-800 text-white font-semibold rounded-md hover:bg-blue-900 transition shadow-lg">
                        Login untuk Mulai Mengadu
                    </a>
                @endauth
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
                info@disperinaker.kendalkab.go.id | (0294) 381275
            </p>

            <div class="border-t border-slate-800 pt-6 text-sm">
                © {{ date('Y') }} DISPERINAKER Kabupaten Kendal.  
                Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

</body>
</html>