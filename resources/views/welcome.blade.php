<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Sekolah')</title>
    <link rel="icon" type="image/png" sizes="16x16" href="/img/image.png">
    <!-- Tailwind CSS + Font + Icon -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800">

    <!-- Header -->
    <header class="bg-white/95 backdrop-blur-md shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="/img/image.png" alt="Logo Sekolah" class="h-10 w-10 rounded-full object-cover">
                    <div>
                        <a href="/" class="text-lg font-semibold text-indigo-700 hover:text-indigo-800 transition">
                            SMK PGRI MUARA KOMAM
                        </a>
                        <p class="text-xs text-gray-500">Mencetak generasi berkarakter dan kompeten</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="#" class="hover:text-indigo-600">Beranda</a>
                    <a href="#" class="hover:text-indigo-600">Profil</a>
                    <a href="#" class="hover:text-indigo-600">Akademik</a>
                    <a href="#" class="hover:text-indigo-600">Galeri</a>
                    <a href="#" class="hover:text-indigo-600">Kontak</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center">
                    @guest
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium shadow hover:bg-indigo-700 transition">
                        Masuk
                    </a>
                    @endguest

                    @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium shadow hover:bg-green-700 transition">
                        Dashboard
                    </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <button id="menu-btn" class="md:hidden text-gray-600 hover:text-indigo-600 text-xl">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200 shadow-md">
            <nav class="flex flex-col px-4 py-3 space-y-2 text-sm">
                <a href="#" class="hover:text-indigo-600">Beranda</a>
                <a href="#" class="hover:text-indigo-600">Profil</a>
                <a href="#" class="hover:text-indigo-600">Akademik</a>
                <a href="#" class="hover:text-indigo-600">Galeri</a>
                <a href="#" class="hover:text-indigo-600">Kontak</a>

                @guest
                <a href="{{ route('login') }}"
                    class="block mt-3 px-3 py-2 text-center bg-indigo-600 text-white rounded shadow hover:bg-indigo-700">
                    Masuk
                </a>
                @endguest

                @auth
                <a href="{{ route('dashboard') }}"
                    class="block mt-3 px-3 py-2 text-center bg-green-600 text-white rounded shadow hover:bg-green-700">
                    Dashboard
                </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-cover bg-center h-[480px] flex items-center"
        style="background-image: url('/images/school-hero.jpg');">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/70 to-indigo-600/60"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 text-white">
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">Selamat Datang di SMK PGRI MUARA KOMAM</h1>
            <p class="mt-4 text-lg max-w-2xl text-gray-100">Belajar, berprestasi, dan berinovasi — bersama membangun masa
                depan.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="#"
                    class="px-6 py-3 bg-yellow-400 text-gray-900 font-semibold rounded-lg shadow hover:brightness-95 transition">
                    Daftar Siswa Baru
                </a>
                <a href="#"
                    class="px-6 py-3 border border-white/40 rounded-lg text-white hover:bg-white/10 transition">Lihat
                    Program</a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-md p-5 hover:shadow-lg transition">
                <h3 class="font-semibold text-indigo-700">Visi & Misi</h3>
                <p class="mt-2 text-sm text-gray-600">Mewujudkan lulusan yang profesional dan berkarakter melalui pendidikan
                    berkualitas.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-5 hover:shadow-lg transition">
                <h3 class="font-semibold text-indigo-700">Fasilitas</h3>
                <p class="mt-2 text-sm text-gray-600">Laboratorium komputer, bengkel praktik, perpustakaan modern, dan ruang
                    multimedia.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-5 hover:shadow-lg transition">
                <h3 class="font-semibold text-indigo-700">Prestasi</h3>
                <p class="mt-2 text-sm text-gray-600">Siswa berprestasi di tingkat provinsi dan nasional dalam bidang kompetensi
                    teknologi.</p>
            </div>
        </div>

        <section class="mt-10 bg-white rounded-lg shadow p-6">
            @yield('content')
        </section>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a class="block p-5 bg-indigo-50 rounded-lg hover:shadow-md transition" href="#">
                <h4 class="font-medium text-indigo-700">Jadwal Pelajaran</h4>
                <p class="text-sm text-gray-600 mt-1">Lihat jadwal harian per kelas dan guru pengampu.</p>
            </a>
            <a class="block p-5 bg-indigo-50 rounded-lg hover:shadow-md transition" href="#">
                <h4 class="font-medium text-indigo-700">Pengumuman</h4>
                <p class="text-sm text-gray-600 mt-1">Informasi penting terkait kegiatan sekolah.</p>
            </a>
            <a class="block p-5 bg-indigo-50 rounded-lg hover:shadow-md transition" href="#">
                <h4 class="font-medium text-indigo-700">PPDB</h4>
                <p class="text-sm text-gray-600 mt-1">Penerimaan peserta didik baru — pendaftaran online.</p>
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-12 bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-8 flex flex-col md:flex-row justify-between gap-6">
            <div>
                <h5 class="font-semibold text-indigo-700">SMK Karya Mandiri</h5>
                <p class="text-sm text-gray-600 mt-2">Jl. Pendidikan No.1 — Kota Contoh. Telepon: (021) 123-456</p>
            </div>
            <div class="flex gap-10">
                <div>
                    <h6 class="font-medium text-indigo-700">Tautan</h6>
                    <ul class="mt-2 text-sm text-gray-600 space-y-1">
                        <li><a href="#" class="hover:text-indigo-600">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-indigo-600">Program Keahlian</a></li>
                        <li><a href="#" class="hover:text-indigo-600">Hubungi</a></li>
                    </ul>
                </div>
                <div>
                    <h6 class="font-medium text-indigo-700">Sosial</h6>
                    <ul class="mt-2 text-sm text-gray-600 space-y-1">
                        <li><a href="#" class="hover:text-indigo-600">Facebook</a></li>
                        <li><a href="#" class="hover:text-indigo-600">Instagram</a></li>
                        <li><a href="#" class="hover:text-indigo-600">YouTube</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="text-center text-xs text-gray-400 pb-6">
            © {{ date('Y') }} SMK Karya Mandiri — All rights reserved
        </div>
    </footer>

    <!-- Script -->
    <script>
        // Toggle mobile menu
        document.getElementById('menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

</body>

</html>