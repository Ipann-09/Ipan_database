<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beranda - ExploreGunung</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    /* [Semua kode CSS sebelumnya tetap sama] */
    .hero-bg {
        background: linear-gradient(rgba(34, 197, 94, 0.4), rgba(21, 128, 61, 0.6)), 
                    url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .destination-card {
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
    }
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        backdrop-filter: blur(5px);
    }
    .modal-content {
        background: white;
        margin: 5% auto;
        padding: 0;
        border-radius: 15px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        animation: modalSlideIn 0.3s ease-out;
    }
    @keyframes modalSlideIn {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .modal-header {
        position: relative;
        height: 200px;
        overflow: hidden;
    }
    .modal-header img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .close-modal {
        position: absolute;
        top: 15px;
        right: 20px;
        color: white;
        font-size: 35px;
        font-weight: bold;
        cursor: pointer;
        background: rgba(0,0,0,0.5);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }
    .close-modal:hover {
        background: rgba(255,0,0,0.7);
    }
    .modal-body {
        padding: 25px;
    }
    .page-bg {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 30%, #15803d 70%, #166534 100%);
        min-height: 100vh;
    }
    .section {
        padding: 4rem 0;
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }
    .section.visible {
        opacity: 1;
        transform: translateY(0);
    }
    .section-title {
        font-size: 2.5rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 3rem;
        color: white;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    .section-content {
        max-width: 800px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.95);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        backdrop-filter: blur(10px);
    }
    .section-content p {
        margin-bottom: 1rem;
        line-height: 1.6;
        color: #374151;
    }
    .section-content ul {
        margin: 1rem 0;
    }
    .section-content ul li {
        margin-bottom: 0.5rem;
        color: #374151;
    }
    .floating-animation {
        animation: floating 3s ease-in-out infinite;
    }
    @keyframes floating {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    .glass-effect {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .cta-button {
        display: inline-block;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        margin-top: 1rem;
        transition: all 0.3s ease;
    }
    .cta-button:hover {
        background: linear-gradient(135deg, #16a34a, #15803d);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(34, 197, 94, 0.3);
    }
    /* New styles for the Bromo content section */
    .bromo-content {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 2.5rem;
        margin: 2rem auto;
        max-width: 900px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        transform: translateY(0);
        transition: all 0.4s ease;
    }
    .bromo-content:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }
    .bromo-title {
        font-size: 2.2rem;
        font-weight: bold;
        color: white;
        margin-bottom: 1.5rem;
        text-align: center;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }
    .bromo-text {
        color: white;
        line-height: 1.7;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
    }
    .bromo-list {
        list-style-type: none;
        padding-left: 0;
    }
    .bromo-list li {
        padding: 0.8rem 1rem;
        margin-bottom: 0.8rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        border-left: 4px solid #22c55e;
        transition: all 0.3s ease;
        color: white;
    }
    .bromo-list li:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateX(5px);
    }
    .bromo-list strong {
        color: #ffd700;
        font-weight: 600;
    }
</style>
</head>
<body class="page-bg">
<!-- Navigation -->
<nav class="bg-white/95 backdrop-blur-sm shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold">🏔️</span>
                </div>
                <h2 class="text-xl font-bold text-gray-800">ExploreGunung</h2>
            </div>
            <div class="hidden md:flex items-center space-x-6">
                <a href="#home" class="text-gray-600 hover:text-green-600 transition-colors">Beranda</a>
                <a href="#destinations" class="text-gray-600 hover:text-green-600 transition-colors">Destinasi</a>
                <a href="#about" class="text-gray-600 hover:text-green-600 transition-colors">Tentang</a>
                <a href="#packages" class="text-gray-600 hover:text-green-600 transition-colors">Paket</a>
                <a href="#contact" class="text-gray-600 hover:text-green-600 transition-colors">Kontak</a>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Halo, Pendaki Hebat!</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors duration-200">
                    Logout
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-bg text-white py-32 relative overflow-hidden" id="home">
    <div class="absolute inset-0 bg-gradient-to-r from-green-900/50 to-emerald-900/50"></div>
    <div class="container mx-auto px-4 text-center relative z-10">
        <div class="floating-animation">
            <h1 class="text-6xl font-bold mb-6 drop-shadow-lg">Jelajahi Keindahan Gunung Indonesia</h1>
            <p class="text-xl mb-8 opacity-90 max-w-2xl mx-auto">Temukan petualangan mendaki yang tak terlupakan di puncak-puncak tertinggi Nusantara. Bergabunglah dengan ribuan pendaki lainnya dalam menjelajahi keajaiban alam Indonesia.</p>
            <a href="#destinations" class="glass-effect text-white px-8 py-4 rounded-full font-semibold hover:bg-green-500/25 transition-all duration-200 inline-block">
                🏔️ Mulai Petualangan
            </a>
        </div>
        <div class="floating-animation flex flex-col md:flex-row justify-center gap-6 mb-8 mt-8">
            <a href="#easy-level" class="level-btn easy-btn text-white bg-green-600 px-8 py-4 rounded-full font-semibold transition-all duration-300 hover:bg-green-700 hover:scale-105 mb-4">
                🟢 Level Mudah
            </a>
            <a href="#medium-level" class="level-btn medium-btn text-white bg-yellow-500 px-8 py-4 rounded-full font-semibold transition-all duration-300 hover:bg-yellow-600 hover:scale-105 mb-4">
                🟡 Level Sedang
            </a>
            <a href="#hard-level" class="level-btn hard-btn text-white bg-red-600 px-8 py-4 rounded-full font-semibold transition-all duration-300 hover:bg-red-700 hover:scale-105">
                🔴 Level Sulit
            </a>
        </div>
    </div>
</section>


<!-- Destinations Section -->
<section class="section" id="destinations">
    <div class="container mx-auto px-4">
        <h2 class="section-title">Destinasi Gunung Populer</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Gunung Bromo -->
            <div class="destination-card rounded-xl overflow-hidden shadow-xl card-hover cursor-pointer" 
                 onclick="showModal('bromo')">
                <div class="relative">
                    <img src="https://archipelagoid.com/wp-content/uploads/2024/07/Gunung-Bromo-Pemandangan-Sunrise.webp" 
                         alt="Gunung Bromo" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Mudah
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Gunung Bromo</h3>
                    <p class="text-gray-600 mb-4">Gunung berapi aktif yang terkenal dengan pemandangan sunrise yang menakjubkan di Jawa Timur.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-semibold">🏔️ 2.329m</span>
                        <button class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200"
                                onclick="event.stopPropagation(); showModal('bromo')">
                            Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Gunung Rinjani -->
            <div class="destination-card rounded-xl overflow-hidden shadow-xl card-hover cursor-pointer" 
                 onclick="showModal('rinjani')">
                <div class="relative">
                    <img src="https://lh5.googleusercontent.com/proxy/A2RdkoCMsChOYd3bd1m0qCGX_1sAtbZtPUE71_GlHHCSKDMCstFcq5hXvAV_CdBNNt2MP_ZEGJAb-9-tpR5LwsqDGvENdYG6zE4527YNvt7xgtKxjR2L68EVetzIJfQSQ_egXYV3RMw" 
                         alt="Gunung Rinjani" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Sedang
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Gunung Rinjani</h3>
                    <p class="text-gray-600 mb-4">Gunung tertinggi kedua di Indonesia dengan danau Segara Anak yang memukau di Lombok.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-semibold">⛰️ 3.726m</span>
                        <button class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200"
                                onclick="event.stopPropagation(); showModal('rinjani')">
                            Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Puncak Jaya -->
            <div class="destination-card rounded-xl overflow-hidden shadow-xl card-hover cursor-pointer" 
                 onclick="showModal('jaya')">
                <div class="relative">
                    <img src="https://imgcdn.espos.id/@espos/images/2022/12/cartenz-pyramid.jpg?quality=60" 
                         alt="Puncak Jaya" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Sulit
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Puncak Jaya</h3>
                    <p class="text-gray-600 mb-4">Puncak tertinggi di Indonesia dan Oceania, tantangan ultimate bagi pendaki profesional.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-semibold">🗻 4.884m</span>
                        <button class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200"
                                onclick="event.stopPropagation(); showModal('jaya')">
                            Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Gunung Semeru -->
            <div class="destination-card rounded-xl overflow-hidden shadow-xl card-hover cursor-pointer" 
                 onclick="showModal('semeru')">
                <div class="relative">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQY60EFRjXWxxE-GrJrcchYLo2nYXF5TzKL4A&s" 
                         alt="Gunung Semeru" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Sulit
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Gunung Semeru</h3>
                    <p class="text-gray-600 mb-4">Gunung tertinggi di Pulau Jawa yang terkenal dengan Ranu Kumbolo dan Mahameru.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-semibold">⛰️ 3.676m</span>
                        <button class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200"
                                onclick="event.stopPropagation(); showModal('semeru')">
                            Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Gunung Merapi -->
            <div class="destination-card rounded-xl overflow-hidden shadow-xl card-hover cursor-pointer" 
                 onclick="showModal('merapi')">
                <div class="relative">
                    <img src="https://media.suara.com/pictures/970x544/2025/03/19/91008-wisata-di-lereng-merapi.jpg" 
                         alt="Gunung Merapi" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Sedang
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Gunung Merapi</h3>
                    <p class="text-gray-600 mb-4">Gunung berapi paling aktif di Indonesia yang menjadi ikon Yogyakarta dan Jawa Tengah.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-semibold">🌋 2.930m</span>
                        <button class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200"
                                onclick="event.stopPropagation(); showModal('merapi')">
                            Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Gunung Kerinchi -->
            <div class="destination-card rounded-xl overflow-hidden shadow-xl card-hover cursor-pointer" 
                 onclick="showModal('kerinchi')">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1519904981063-b0cf448d479e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                         alt="Gunung Kerinchi" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Sulit
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Gunung Kerinchi</h3>
                    <p class="text-gray-600 mb-4">Puncak tertinggi di Sumatera dengan taman nasional yang kaya akan flora dan fauna.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-semibold">🏔️ 3.805m</span>
                        <button class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200"
                                onclick="event.stopPropagation(); showModal('kerinchi')">
                            Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section" id="about">
    <div class="container mx-auto px-4">
        <h2 class="section-title">Tentang Kami</h2>
        <div class="section-content">
            <p>ExploreGunung adalah platform yang didedikasikan untuk memperkenalkan keindahan dan tantangan mendaki gunung di Indonesia kepada para pecinta alam. Kami berkomitmen untuk memberikan informasi akurat, panduan lengkap, dan inspirasi bagi para pendaki yang ingin menjelajahi puncak-puncak tertinggi Nusantara.</p>
            <p>Dengan tim yang terdiri dari para pendaki berpengalaman, guide profesional, dan pecinta alam, kami menyajikan panduan lengkap untuk berbagai destinasi gunung di Indonesia, mulai dari yang cocok untuk pemula hingga tantangan untuk pendaki expert.</p>
            <p>Misi kami adalah mempromosikan aktivitas mendaki gunung yang aman, bertanggung jawab, dan berkelanjutan yang menghormati alam serta budaya lokal. Kami juga berkomitmen untuk mendukung konservasi alam dan pemberdayaan masyarakat lokal di sekitar kawasan gunung.</p>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="section" id="packages">
    <div class="container mx-auto px-4">
        <h2 class="section-title">Paket Pendakian</h2>
        <div class="section-content">
            <p>Kami menawarkan berbagai paket pendakian yang dirancang untuk memberikan pengalaman terbaik dalam menjelajahi gunung-gunung Indonesia. Setiap paket kami disusun dengan cermat untuk memenuhi kebutuhan berbagai tingkat kemampuan pendaki.</p>
            <p>Beberapa pilihan paket pendakian kami:</p>
            <ul style="list-style-type: none; margin: 20px 0;">
                <li><strong>🏃‍♂️ Paket Pemula:</strong> Pendakian gunung dengan tingkat kesulitan mudah hingga sedang</li>
                <li><strong>⛰️ Paket Intermediate:</strong> Eksplorasi gunung dengan tantangan yang lebih menantang</li>
                <li><strong>🗻 Paket Expert:</strong> Pendakian gunung tertinggi untuk pendaki berpengalaman</li>
                <li><strong>🌅 Paket Sunrise:</strong> Khusus untuk menikmati sunrise spektakuler di puncak</li>
                <li><strong>👨‍👩‍👧‍👦 Paket Keluarga:</strong> Pendakian yang aman dan menyenangkan untuk seluruh keluarga</li>
                <li><strong>📸 Paket Photography:</strong> Pendakian dengan focus pada spot foto terbaik</li>
            </ul>
            <p>Setiap paket sudah termasuk guide berpengalaman, peralatan dasar, makanan, dan akomodasi sesuai kebutuhan. Paket dapat disesuaikan dengan preferensi dan kebutuhan grup Anda. Hubungi kami untuk informasi lebih lanjut dan penawaran khusus.</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section" id="contact">
    <div class="container mx-auto px-4">
        <h2 class="section-title">Hubungi Kami</h2>
        <div class="section-content">
            <p>Kami senang mendengar dari Anda! Jika Anda memiliki pertanyaan, ingin konsultasi tentang persiapan pendakian, atau membutuhkan informasi lebih lanjut tentang destinasi gunung di Indonesia, jangan ragu untuk menghubungi kami.</p>
            <p><strong>📧 Email:</strong> info@exploregunung.id</p>
            <p><strong>📱 WhatsApp:</strong> +62 877-9207-8541</p>
            <p><strong>📞 Telepon:</strong> +62 877-9207-8541</p>
            <p><strong>📍 Alamat:</strong> Jl. Pendaki Gunung No. 123, Surakarta, Jawa Tengah 57126</p>
            <p><strong>🕐 Jam Operasional:</strong> Senin-Jumat, 08.00-17.00 WIB | Sabtu-Minggu, 09.00-15.00 WIB</p>
            <p><strong>🚨 Emergency Contact:</strong> +62 811-9999-8888 (24/7)</p>
            <p class="mt-4 p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
                <strong>💡 Tips:</strong> Untuk respon lebih cepat, silakan hubungi kami via WhatsApp dengan menyertakan informasi destinasi yang diminati, tanggal rencana pendakian, dan jumlah peserta.
            </p>
        </div>
    </div>
</section>

<!-- Modal Structure -->
<div id="destinationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <img id="modalImage" src="" alt="Destination Image">
            <div class="close-modal" onclick="closeModal()">&times;</div>
        </div>
        <div class="modal-body">
            <h2 id="modalTitle">Destination Title</h2>
            <p id="modalDescription">Detailed description will appear here.</p>
            <div id="modalDetails"></div>
            <a href="#" class="cta-button" id="modalPackageLink">Lihat Paket Pendakian</a>
        </div>
    </div>
</div>

<script>
    // Destination data
    const destinations = {
        bromo: {
            title: "Gunung Bromo - Ikon Jawa Timur",
            image: "https://images.unsplash.com/photo-1518837695005-2083093ee35b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80",
            description: "Gunung Bromo di Jawa Timur adalah salah satu gunung berapi aktif yang paling terkenal di Indonesia. Dengan ketinggian 2.329 meter, Bromo menawarkan pemandangan sunrise yang spektakuler dan lautan pasir yang memukau.",
            details: `
                <p>Pengalaman menakjubkan di Gunung Bromo:</p>
                <ul>
                    <li><strong>🌅 Sunrise Point:</strong> Penanjakan 1 dan Bukit Kingkong untuk melihat sunrise terbaik</li>
                    <li><strong>🏜️ Lautan Pasir:</strong> Bentangan pasir seluas 10 km dengan jeep atau berkuda</li>
                    <li><strong>🌋 Kawah Bromo:</strong> Mendaki 253 anak tangga menuju bibir kawah aktif</li>
                    <li><strong>🏛️ Pura Luhur Poten:</strong> Pura Hindu di tengah lautan pasir</li>
                    <li><strong>🌿 Bukit Teletubbies:</strong> Padang savana hijau yang indah</li>
                </ul>
                <p><strong>💡 Tips Pendakian:</strong> Berangkat dini hari (03:00) untuk sunrise, bawa jaket tebal karena suhu bisa mencapai 5°C, dan siapkan masker untuk melindungi dari abu vulkanik.</p>
            `,
            packageLink: "#bromo-packages"
        },
        rinjani: {
            title: "Gunung Rinjani - Permata Lombok",
            image: "https://images.unsplash.com/photo-1571115764595-644a1f56a55c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80",
            description: "Gunung Rinjani adalah gunung tertinggi kedua di Indonesia yang terletak di Lombok. Memiliki danau Segara Anak yang indah, Rinjani menawarkan pengalaman mendaki yang menantang.",
            details: `
                <p>Fasilitas dan pengalaman di Gunung Rinjani:</p>
                <ul>
                    <li><strong>🏞️ Danau Segara Anak:</strong> Danau yang indah di tengah kaldera</li>
                    <li><strong>🏕️ Camping Area:</strong> Tempat camping yang nyaman dan pemandangan menakjubkan</li>
                    <li><strong>🌄 Puncak Rinjani:</strong> Mendaki ke puncak untuk pemandangan luar biasa</li>
                </ul>
                <p><strong>💡 Tips Pendakian:</strong> Bawa peralatan yang tepat dan pastikan fisik dalam kondisi prima.</p>
            `,
            packageLink: "#rinjani-packages"
        },
        // Tambahkan data untuk gunung lainnya di sini
    };

    function showModal(destination) {
        const data = destinations[destination];
        document.getElementById('modalTitle').innerText = data.title;
        document.getElementById('modalImage').src = data.image;
        document.getElementById('modalDescription').innerText = data.description;
        document.getElementById('modalDetails').innerHTML = data.details;
        document.getElementById('modalPackageLink').href = data.packageLink;
        document.getElementById('destinationModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('destinationModal').style.display = 'none';
    }

    // Fungsi logout
    function handleLogout() {
        // Tampilkan konfirmasi
        const confirmLogout = confirm("Apakah Anda yakin ingin logout?");
        
        if (confirmLogout) {
            // Simulasi proses logout
            alert("Logout berhasil! Anda akan dialihkan ke halaman login.");
            
            // Redirect ke halaman login (ganti dengan URL yang sesuai)
            window.location.href = "login.html"; // Ganti dengan halaman login Anda
        }
    }

    // Tambahkan event listener untuk tombol logout
    document.addEventListener('DOMContentLoaded', function() {
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', handleLogout);
        }
    });

    // Smooth scroll and animation for sections
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            target.scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => {
                target.classList.add('visible');
            }, 300); // Delay for visibility animation
        });
    });

    // Add visibility class to sections on load
    window.addEventListener('load', () => {
        document.querySelectorAll('.section').forEach(section => {
            section.classList.add('visible');
        });
    });
</script>
</body>
</html>
