<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Disperinaker Kendal</title>
    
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

        details summary::-webkit-details-marker {
            display: none;
        }

        details[open] summary svg {
            transform: rotate(180deg);
        }

        details summary svg {
            transition: transform 0.3s ease;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- NAVBAR -->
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

    <!-- CONTENT -->
    <section class="pt-32 pb-24 bg-gray-50">
        <div class="container mx-auto px-6">

            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900">
                    Pertanyaan Umum (FAQ)
                </h2>
                <div class="section-title-line"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Temukan jawaban atas pertanyaan yang sering diajukan seputar sistem pengaduan ketenagakerjaan
                </p>
            </div>

            <div class="max-w-3xl mx-auto space-y-4">
                
                <!-- FAQ 1 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Bagaimana cara membuat pengaduan?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Anda perlu mendaftar atau login terlebih dahulu, kemudian isi formulir pengaduan dengan detail permasalahan, upload bukti pendukung, dan kirim.
                    </div>
                </details>

                <!-- FAQ 2 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Berapa lama pengaduan saya diproses?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Pengaduan akan ditindaklanjuti maksimal 3-5 hari kerja. Anda dapat memantau status pengaduan melalui dashboard akun Anda. Untuk kasus yang lebih kompleks, waktu penanganan mungkin lebih lama dan akan dikomunikasikan kepada Anda.
                    </div>
                </details>

                <!-- FAQ 3 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Apakah data saya aman?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Ya, semua data yang Anda kirimkan terenkripsi dan dijaga kerahasiaannya sesuai dengan peraturan perlindungan data pribadi. Kami berkomitmen untuk melindungi privasi dan keamanan informasi pribadi Anda. Data hanya akan digunakan untuk keperluan penanganan pengaduan.
                    </div>
                </details>

                <!-- FAQ 4 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Dokumen apa yang perlu dilampirkan?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Lampirkan bukti pendukung seperti:
                        <ul class="list-disc ml-6 mt-2 space-y-1">
                            <li>Foto atau screenshot percakapan</li>
                            <li>Surat perjanjian kerja atau kontrak</li>
                            <li>Slip gaji atau bukti pembayaran</li>
                            <li>Surat peringatan atau dokumen terkait</li>
                            <li>Dokumen lain yang relevan dengan masalah ketenagakerjaan</li>
                        </ul>
                    </div>
                </details>

                <!-- FAQ 5 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Bagaimana cara melacak status pengaduan?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Login ke akun Anda dan buka halaman dashboard. Di sana Anda dapat melihat semua pengaduan yang pernah Anda buat beserta status terkininya (Menunggu, Diproses, Selesai, atau Ditolak). Anda juga akan menerima notifikasi email ketika ada perubahan status.
                    </div>
                </details>

                <!-- FAQ 6 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Apakah bisa mengadu tanpa login?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Tidak, Anda harus mendaftar dan login terlebih dahulu. Hal ini diperlukan untuk menjamin keamanan data, memudahkan pelacakan status pengaduan, dan memastikan bahwa pengaduan dapat ditindaklanjuti dengan baik.
                    </div>
                </details>

                <!-- FAQ 7 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Apa yang harus dilakukan jika pengaduan tidak ditanggapi?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Jika pengaduan Anda belum ditanggapi setelah 5 hari kerja, Anda dapat menghubungi kami langsung melalui:
                        <ul class="list-disc ml-6 mt-2 space-y-1">
                            <li>Telepon: (0294) 381275</li>
                            <li>Email: info@disperinaker.kendalkab.go.id</li>
                            <li>Datang langsung ke kantor kami di Jl. Raya Soekarno-Hatta No. 62, Kendal</li>
                        </ul>
                    </div>
                </details>

                <!-- FAQ 8 -->
                <details class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 hover:bg-gray-50 flex justify-between items-center">
                        <span>Apakah ada biaya untuk menggunakan layanan ini?</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-4 text-gray-600 border-t border-gray-100">
                        Tidak, layanan pengaduan ini sepenuhnya <strong>GRATIS</strong>. Tidak ada biaya apapun yang dikenakan untuk mendaftar, mengajukan pengaduan, atau konsultasi terkait masalah ketenagakerjaan.
                    </div>
                </details>

            </div>

            <!-- CTA -->
            <div class="text-center mt-16">
                <p class="text-gray-600 mb-6">Masih ada pertanyaan lain?</p>
                <a href="{{ route('home') }}#features" class="inline-block px-8 py-3 bg-blue-800 text-white font-semibold rounded-md hover:bg-blue-900 transition">
                    Hubungi Kami
                </a>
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