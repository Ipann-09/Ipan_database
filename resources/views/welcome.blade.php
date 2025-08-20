<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Jelajahi keindahan alam Indonesia dengan ExploreGunung. Temukan destinasi pendakian terbaik, pemandangan spektakuler, dan petualangan tak terlupakan.">
    <meta name="keywords" content="pendakian gunung, wisata alam, petualangan, camping, fotografi alam, Indonesia">
    <meta name="author" content="ExploreGunung">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ExploreGunung - Petualangan Gunung Tak Terlupakan</title>

    <!-- Favicon -->
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/69/69906.png" type="image/png">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                }
            },
            plugins: [],
        }
    </script>
    
    <style>
        [x-cloak] { display: none !important; }
        html {
            scroll-behavior: smooth;
        }
        /* Pop-out effect for interactive elements */
        .pop-out {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .pop-out:hover, .pop-out:focus {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
        }
        .pop-out:active {
            transform: translateY(-1px);
        }
        /* Enhance button hover states */
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px -2px rgba(16, 185, 129, 0.4);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Navbar -->
    <nav x-data="{ isOpen: false }" class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <img class="h-10 w-auto" src="https://cdn-icons-png.flaticon.com/512/69/69906.png" alt="ExploreGunung Logo">
                        <span class="ml-2 text-xl font-bold text-green-600">ExploreGunung</span>
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('login') }}" class="pop-out bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-all duration-300 shadow-md btn-hover">
                        Masuk / Daftar
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="isOpen = !isOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-green-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-green-500">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="isOpen" @click.away="isOpen = false" class="md:hidden bg-white border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#beranda" class="pop-out block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-green-600 hover:bg-gray-50 transition-all duration-300">Beranda</a>
                <a href="#destinasi" class="pop-out block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-green-600 hover:bg-gray-50 transition-all duration-300">Destinasi</a>
                <a href="#tentang" class="pop-out block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-green-600 hover:bg-gray-50 transition-all duration-300">Tentang</a>
                <a href="#kontak" class="pop-out block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-green-600 hover:bg-gray-50 transition-all duration-300">Kontak</a>
                <a href="{{ route('login') }}" class="pop-out block w-full text-center bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-all duration-300 mt-2 btn-hover">
                    Masuk / Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="bg-gradient-to-br from-green-50 to-green-100 py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:flex lg:items-center lg:justify-between">
                <!-- Konten -->
                <div class="lg:w-1/2">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
                        Petualangan Gunung <span class="text-green-600">Tak Terlupakan</span>
                    </h1>
                    <p class="mt-4 text-lg md:text-xl text-gray-600">
                        Temukan keindahan puncak-puncak Indonesia, jelajahi hutan, 
                        dan rasakan sensasi mendaki di alam bebas bersama para pemandu profesional.
                    </p>

                    <!-- Tombol Aksi -->
                    <div class="mt-8 flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="{{ route('register') }}" class="pop-out inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-green-600 hover:bg-green-700 transition-all duration-300 btn-hover">
                            Mulai Petualangan
                            <svg class="ml-2 -mr-1 w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#destinasi" class="pop-out inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-green-700 bg-white hover:bg-gray-50 transition-all duration-300 btn-hover">
                            Jelajahi Destinasi
                        </a>
                    </div>

                    <!-- Statistik -->
                    <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div class="bg-white bg-opacity-80 backdrop-blur-sm p-4 rounded-xl shadow-sm text-center">
                            <p class="text-2xl font-bold text-green-600">99%</p>
                            <p class="text-sm text-gray-600">Kepuasan Pendaki</p>
                        </div>
                        <div class="bg-white bg-opacity-80 backdrop-blur-sm p-4 rounded-xl shadow-sm text-center">
                            <p class="text-2xl font-bold text-green-600">500+</p>
                            <p class="text-sm text-gray-600">Pendaki Bergabung</p>
                        </div>
                        <div class="bg-white bg-opacity-80 backdrop-blur-sm p-4 rounded-xl shadow-sm text-center">
                            <p class="text-2xl font-bold text-green-600">50+</p>
                            <p class="text-sm text-gray-600">Destinasi Tersedia</p>
                        </div>
                    </div>
                </div>

                <!-- Gambar -->
                <div class="mt-10 lg:mt-0 lg:ml-10 lg:w-1/2">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80" 
                             alt="Pendakian Gunung" 
                             class="rounded-xl shadow-2xl transform hover:scale-105 transition-all duration-300 pop-out">
                        <div class="absolute -bottom-4 -right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg">
                            <p class="text-sm font-medium">Gunung Terpopuler</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur Unggulan -->
    <section id="fitur" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Kenapa Memilih Kami?
                </h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Kami menyediakan pengalaman mendaki yang aman, nyaman, dan tak terlupakan
                </p>
            </div>

            <div class="mt-16 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                <!-- Fitur 1 -->
                <div class="group bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-green-100 pop-out card-hover">
                    <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-100 transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pendakian Terorganisir</h3>
                    <p class="text-gray-600">
                        Nikmati pendakian dengan jadwal terencana, jalur terjamin aman, dan fasilitas pendukung lengkap.
                    </p>
                </div>

                <!-- Fitur 2 -->
                <div class="group bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-green-100 pop-out card-hover">
                    <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-100 transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h3m9 0h-3m4 0h2M7 14H5v-2h2v2zm4 0H9v-2h2v2zm4 0h-2v-2h2v2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Camping Nyaman</h3>
                    <p class="text-gray-600">
                        Rasakan sensasi menginap di alam bebas dengan peralatan camping berkualitas tinggi.
                    </p>
                </div>

                <!-- Fitur 3 -->
                <div class="group bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-green-100 pop-out card-hover">
                    <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-100 transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Fotografi Profesional</h3>
                    <p class="text-gray-600">
                        Abadikan momen terbaik perjalananmu dengan jasa fotografer profesional kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="kontak" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Hubungi Kami
                </h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Kami senang mendengar dari Anda! Jika Anda memiliki pertanyaan atau butuh informasi lebih lanjut.
                </p>
            </div>
            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Email</h3>
                    <p class="text-gray-600">info@exploregunung.id</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Telepon</h3>
                    <p class="text-gray-600">+62 877-9207-8541</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">WhatsApp</h3>
                    <p class="text-gray-600">+62 877-9207-8541</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Alamat</h3>
                    <p class="text-gray-600">Jl. Pendaki Gunung No. 123, Surakarta, Jawa Tengah 57126</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
