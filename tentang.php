<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami - Natera Properti</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeInLeft {
      from { opacity: 0; transform: translateX(-40px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(40px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-25px) rotate(5deg); }
    }
    
    @keyframes pulse-glow {
      0%, 100% { box-shadow: 0 0 20px rgba(167, 139, 250, 0.4); }
      50% { box-shadow: 0 0 40px rgba(167, 139, 250, 0.8); }
    }
    
    .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
    .fade-in-left { animation: fadeInLeft 0.8s ease-out forwards; }
    .fade-in-right { animation: fadeInRight 0.8s ease-out forwards; }
    .float-animation { animation: float 6s ease-in-out infinite; }
    .pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
    
    .gradient-text {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .glass-morphism {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .card-3d {
      transform-style: preserve-3d;
      transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card-3d:hover {
      transform: rotateY(5deg) rotateX(5deg) scale(1.05);
    }
    
    @media (max-width: 768px) {
      .card-3d:hover {
        transform: scale(1.02);
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-pink-50">

<?php include 'navbar.php'; ?>
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 pt-24 sm:pt-32 pb-20 sm:pb-28 mt-16 sm:mt-20 overflow-hidden">
  <div class="absolute inset-0 opacity-20">
    <div class="absolute top-20 left-10 w-64 sm:w-96 h-64 sm:h-96 bg-white rounded-full blur-3xl float-animation"></div>
    <div class="absolute bottom-20 right-10 w-56 sm:w-80 h-56 sm:h-80 bg-pink-300 rounded-full blur-3xl float-animation" style="animation-delay: 2s;"></div>
  </div>
  
  <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <div class="fade-in-up">
      <span class="inline-flex items-center px-4 sm:px-6 py-2 mb-4 sm:mb-6 text-xs sm:text-sm font-semibold text-white bg-white/20 backdrop-blur-sm rounded-full border border-white/30">
        <i class="fas fa-building mr-2"></i>Established Since 2014
      </span>
      <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white mb-4 sm:mb-6 leading-tight px-4">
        Tentang
        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-pink-300 to-purple-300">Natera Properti</span>
      </h1>
      <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-white/90 mb-6 sm:mb-8 max-w-4xl mx-auto leading-relaxed px-4">
        Lebih dari sekedar developer, kami adalah mitra terpercaya dalam mewujudkan hunian impian keluarga Indonesia
      </p>
      
      <div class="mt-8 sm:mt-12 animate-bounce">
        <i class="fas fa-chevron-down text-white text-xl sm:text-2xl"></i>
      </div>
    </div>
  </div>
  
  <div class="absolute bottom-0 left-0 w-full">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
      <path d="M0 120L60 105C120 90 240 60 360 52.5C480 45 600 60 720 67.5C840 75 960 75 1080 67.5C1200 60 1320 45 1380 37.5L1440 30V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F9FAFB"/>
    </svg>
  </div>
</div>

<!-- Stats Counter -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 sm:-mt-16 relative z-20 mb-12 sm:mb-20">
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
    <div class="glass-morphism rounded-2xl sm:rounded-3xl p-4 sm:p-8 text-center card-3d shadow-2xl">
      <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-1 sm:mb-2">10+</div>
      <div class="text-xs sm:text-sm lg:text-base text-gray-600 font-medium">Tahun Pengalaman</div>
      <div class="mt-2 sm:mt-4">
        <i class="fas fa-calendar-alt text-purple-500 text-xl sm:text-2xl lg:text-3xl"></i>
      </div>
    </div>
    <div class="glass-morphism rounded-2xl sm:rounded-3xl p-4 sm:p-8 text-center card-3d shadow-2xl">
      <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-1 sm:mb-2">25+</div>
      <div class="text-xs sm:text-sm lg:text-base text-gray-600 font-medium">Cluster Dibangun</div>
      <div class="mt-2 sm:mt-4">
        <i class="fas fa-home text-blue-500 text-xl sm:text-2xl lg:text-3xl"></i>
      </div>
    </div>
    <div class="glass-morphism rounded-2xl sm:rounded-3xl p-4 sm:p-8 text-center card-3d shadow-2xl">
      <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-1 sm:mb-2">5000+</div>
      <div class="text-xs sm:text-sm lg:text-base text-gray-600 font-medium">Keluarga Bahagia</div>
      <div class="mt-2 sm:mt-4">
        <i class="fas fa-users text-pink-500 text-xl sm:text-2xl lg:text-3xl"></i>
      </div>
    </div>
    <div class="glass-morphism rounded-2xl sm:rounded-3xl p-4 sm:p-8 text-center card-3d shadow-2xl">
      <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-1 sm:mb-2">98%</div>
      <div class="text-xs sm:text-sm lg:text-base text-gray-600 font-medium">Tingkat Kepuasan</div>
      <div class="mt-2 sm:mt-4">
        <i class="fas fa-star text-yellow-500 text-xl sm:text-2xl lg:text-3xl"></i>
      </div>
    </div>
  </div>
</div>

<!-- Introduction Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
    <div class="fade-in-left order-2 lg:order-1">
      <span class="inline-block px-3 sm:px-4 py-2 bg-purple-100 text-purple-600 rounded-full text-xs sm:text-sm font-semibold mb-4 sm:mb-6">
        <i class="fas fa-info-circle mr-2"></i>Siapa Kami
      </span>
      <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-4 sm:mb-6 text-gray-900 leading-tight">
        Membangun Lebih dari
        <span class="gradient-text block sm:inline"> Sekedar Rumah</span>
      </h2>
      <p class="text-base sm:text-lg text-gray-700 leading-relaxed mb-4 sm:mb-6">
        Natera Properti adalah perusahaan pengembang yang berkomitmen menghadirkan hunian modern, aman, dan nyaman
        untuk keluarga Indonesia. Dengan pengalaman lebih dari 10 tahun dan integritas tinggi, kami terus mengembangkan kawasan hunian
        yang strategis, terjangkau, dan ramah lingkungan.
      </p>
      <p class="text-base sm:text-lg text-gray-700 leading-relaxed mb-6 sm:mb-8">
        Kami percaya bahwa setiap keluarga berhak memiliki rumah yang nyaman dan berkualitas. Oleh karena itu, 
        kami selalu mengutamakan kualitas konstruksi, desain yang fungsional, dan lokasi yang strategis dalam 
        setiap proyek yang kami kembangkan.
      </p>
      <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4">
        <a href="#" class="inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold rounded-xl hover:shadow-2xl transition transform hover:scale-105 text-sm sm:text-base">
          <i class="fas fa-home mr-2"></i>Lihat Proyek Kami
        </a>
        <a href="#vision-mission" class="inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 bg-white text-purple-600 font-bold rounded-xl border-2 border-purple-200 hover:border-purple-400 transition text-sm sm:text-base">
          <i class="fas fa-arrow-down mr-2"></i>Pelajari Lebih Lanjut
        </a>
      </div>
    </div>
    
    <div class="fade-in-right relative order-1 lg:order-2">
      <div class="relative">
        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800" alt="Modern House" class="rounded-2xl sm:rounded-3xl shadow-2xl w-full">
        <div class="absolute -bottom-4 sm:-bottom-8 -left-4 sm:-left-8 bg-gradient-to-r from-purple-600 to-pink-600 text-white p-4 sm:p-8 rounded-xl sm:rounded-2xl shadow-2xl pulse-glow">
          <div class="text-2xl sm:text-4xl font-bold mb-1 sm:mb-2">100%</div>
          <div class="text-xs sm:text-sm">Kepuasan Pelanggan</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Vision & Mission -->
<div id="vision-mission" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
  <div class="text-center mb-12 sm:mb-16 fade-in-up">
    <span class="inline-block px-3 sm:px-4 py-2 bg-blue-100 text-blue-600 rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4">
      <i class="fas fa-eye mr-2"></i>Visi & Misi
    </span>
    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-3 sm:mb-4 px-4">Tujuan & Komitmen Kami</h2>
    <p class="text-base sm:text-lg lg:text-xl text-gray-600 max-w-3xl mx-auto px-4">Membangun masa depan yang lebih baik melalui hunian berkualitas</p>
  </div>
  
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
    <div class="relative group fade-in-left">
      <div class="absolute inset-0 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl sm:rounded-3xl transform group-hover:scale-105 transition duration-500"></div>
      <div class="relative bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl sm:rounded-3xl p-6 sm:p-10 lg:p-12 text-white shadow-2xl overflow-hidden">
        <div class="absolute top-0 right-0 w-48 sm:w-64 h-48 sm:h-64 bg-white/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
          <div class="w-14 h-14 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-white/20 backdrop-blur-sm rounded-xl sm:rounded-2xl flex items-center justify-center mb-4 sm:mb-6 lg:mb-8 pulse-glow">
            <i class="fas fa-eye text-2xl sm:text-3xl lg:text-4xl"></i>
          </div>
          <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold mb-4 sm:mb-6">Visi Kami</h3>
          <p class="text-base sm:text-lg lg:text-xl text-blue-100 leading-relaxed mb-4 sm:mb-6 lg:mb-8">
            Menjadi pengembang properti terpercaya yang memberikan nilai terbaik bagi masyarakat dan 
            berkontribusi dalam mewujudkan hunian impian setiap keluarga Indonesia.
          </p>
          <div class="flex items-center space-x-3 sm:space-x-4 text-blue-200">
            <i class="fas fa-quote-left text-xl sm:text-2xl lg:text-3xl opacity-50"></i>
            <span class="text-xs sm:text-sm italic">Building Dreams, Creating Homes</span>
          </div>
        </div>
      </div>
    </div>

    <div class="relative group fade-in-right">
      <div class="absolute inset-0 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl sm:rounded-3xl transform group-hover:scale-105 transition duration-500"></div>
      <div class="relative bg-gradient-to-br from-green-500 to-green-700 rounded-2xl sm:rounded-3xl p-6 sm:p-10 lg:p-12 text-white shadow-2xl overflow-hidden">
        <div class="absolute top-0 right-0 w-48 sm:w-64 h-48 sm:h-64 bg-white/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
          <div class="w-14 h-14 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-white/20 backdrop-blur-sm rounded-xl sm:rounded-2xl flex items-center justify-center mb-4 sm:mb-6 lg:mb-8 pulse-glow">
            <i class="fas fa-bullseye text-2xl sm:text-3xl lg:text-4xl"></i>
          </div>
          <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold mb-4 sm:mb-6">Misi Kami</h3>
          <ul class="space-y-3 sm:space-y-4 lg:space-y-5 text-sm sm:text-base lg:text-lg">
            <li class="flex items-start group/item">
              <div class="bg-white/20 p-2 rounded-lg mr-3 sm:mr-4 flex-shrink-0 group-hover/item:scale-110 transition">
                <i class="fas fa-check text-base sm:text-lg lg:text-xl"></i>
              </div>
              <span class="text-green-100">Menyediakan hunian berkualitas dengan harga yang kompetitif dan terjangkau</span>
            </li>
            <li class="flex items-start group/item">
              <div class="bg-white/20 p-2 rounded-lg mr-3 sm:mr-4 flex-shrink-0 group-hover/item:scale-110 transition">
                <i class="fas fa-check text-base sm:text-lg lg:text-xl"></i>
              </div>
              <span class="text-green-100">Mengutamakan kepuasan dan membangun kepercayaan pelanggan</span>
            </li>
            <li class="flex items-start group/item">
              <div class="bg-white/20 p-2 rounded-lg mr-3 sm:mr-4 flex-shrink-0 group-hover/item:scale-110 transition">
                <i class="fas fa-check text-base sm:text-lg lg:text-xl"></i>
              </div>
              <span class="text-green-100">Membangun lingkungan hijau yang berkelanjutan untuk generasi masa depan</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Core Values -->
<div class="bg-white py-12 sm:py-16 lg:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12 sm:mb-16 fade-in-up">
      <span class="inline-block px-3 sm:px-4 py-2 bg-purple-100 text-purple-600 rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4">
        <i class="fas fa-gem mr-2"></i>Nilai-Nilai Kami
      </span>
      <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-3 sm:mb-4 px-4">Prinsip yang Kami Pegang</h2>
      <p class="text-base sm:text-lg lg:text-xl text-gray-600 max-w-3xl mx-auto px-4">Fondasi kuat yang membimbing setiap langkah kami</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
      <div class="group fade-in-up bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl sm:rounded-3xl p-6 sm:p-8 lg:p-10 hover:shadow-2xl transition transform hover:-translate-y-2">
        <div class="relative mb-6 sm:mb-8">
          <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto group-hover:scale-110 transition duration-500 pulse-glow">
            <i class="fas fa-shield-alt text-white text-3xl sm:text-4xl"></i>
          </div>
        </div>
        <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 text-gray-900 text-center">Integritas</h3>
        <p class="text-sm sm:text-base text-gray-600 text-center leading-relaxed">Kami berkomitmen pada kejujuran, transparansi, dan etika bisnis yang tinggi dalam setiap transaksi dan interaksi</p>
      </div>

      <div class="group fade-in-up bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl sm:rounded-3xl p-6 sm:p-8 lg:p-10 hover:shadow-2xl transition transform hover:-translate-y-2" style="animation-delay: 0.1s;">
        <div class="relative mb-6 sm:mb-8">
          <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto group-hover:scale-110 transition duration-500 pulse-glow">
            <i class="fas fa-star text-white text-3xl sm:text-4xl"></i>
          </div>
        </div>
        <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 text-gray-900 text-center">Kualitas</h3>
        <p class="text-sm sm:text-base text-gray-600 text-center leading-relaxed">Standar tertinggi dalam pemilihan material, proses konstruksi, dan pelayanan kepada setiap pelanggan</p>
      </div>

      <div class="group fade-in-up bg-gradient-to-br from-pink-50 to-red-50 rounded-2xl sm:rounded-3xl p-6 sm:p-8 lg:p-10 hover:shadow-2xl transition transform hover:-translate-y-2 md:col-span-3 lg:col-span-1" style="animation-delay: 0.2s;">
        <div class="relative mb-6 sm:mb-8">
          <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-pink-500 to-red-500 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto group-hover:scale-110 transition duration-500 pulse-glow">
            <i class="fas fa-heart text-white text-3xl sm:text-4xl"></i>
          </div>
        </div>
        <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 text-gray-900 text-center">Kepedulian</h3>
        <p class="text-sm sm:text-base text-gray-600 text-center leading-relaxed">Mengutamakan kebutuhan, kepuasan, dan membangun hubungan jangka panjang dengan pelanggan kami</p>
      </div>
    </div>
  </div>
</div>

<!-- Why Choose Us -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
  <div class="text-center mb-12 sm:mb-16 fade-in-up">
    <span class="inline-block px-3 sm:px-4 py-2 bg-yellow-100 text-yellow-600 rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4">
      <i class="fas fa-trophy mr-2"></i>Keunggulan Kami
    </span>
    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-3 sm:mb-4 px-4">Mengapa Memilih Natera Properti?</h2>
    <p class="text-base sm:text-lg lg:text-xl text-gray-600 max-w-3xl mx-auto px-4">Alasan mengapa ribuan keluarga mempercayai kami</p>
  </div>
  
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
    <div class="group bg-white rounded-xl sm:rounded-2xl p-5 sm:p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 fade-in-up">
      <div class="flex items-start">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3 sm:p-4 rounded-lg sm:rounded-xl group-hover:scale-110 transition duration-500 flex-shrink-0">
          <i class="fas fa-certificate text-white text-lg sm:text-2xl"></i>
        </div>
        <div class="ml-4 sm:ml-5">
          <h4 class="font-bold text-base sm:text-lg lg:text-xl mb-2 sm:mb-3 text-gray-900">Pengalaman Terpercaya</h4>
          <p class="text-sm sm:text-base text-gray-600">Lebih dari 10 tahun pengalaman dalam mengembangkan properti residensial berkualitas</p>
        </div>
      </div>
    </div>

    <div class="group bg-white rounded-xl sm:rounded-2xl p-5 sm:p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 fade-in-up" style="animation-delay: 0.1s;">
      <div class="flex items-start">
        <div class="bg-gradient-to-br from-green-500 to-green-600 p-3 sm:p-4 rounded-lg sm:rounded-xl group-hover:scale-110 transition duration-500 flex-shrink-0">
          <i class="fas fa-map-marker-alt text-white text-lg sm:text-2xl"></i>
        </div>
        <div class="ml-4 sm:ml-5">
          <h4 class="font-bold text-base sm:text-lg lg:text-xl mb-2 sm:mb-3 text-gray-900">Lokasi Strategis</h4>
          <p class="text-sm sm:text-base text-gray-600">Dekat dengan pusat kota, sekolah berkualitas, rumah sakit, dan fasilitas umum lengkap</p>
        </div>
      </div>
    </div>

    <div class="group bg-white rounded-xl sm:rounded-2xl p-5 sm:p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 fade-in-up" style="animation-delay: 0.2s;">
      <div class="flex items-start">
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 p-3 sm:p-4 rounded-lg sm:rounded-xl group-hover:scale-110 transition duration-500 flex-shrink-0">
          <i class="fas fa-tags text-white text-lg sm:text-2xl"></i>
        </div>
        <div class="ml-4 sm:ml-5">
          <h4 class="font-bold text-base sm:text-lg lg:text-xl mb-2 sm:mb-3 text-gray-900">Harga Kompetitif</h4>
          <p class="text-sm sm:text-base text-gray-600">Skema pembayaran fleksibel dengan harga terjangkau dan promo menarik setiap bulan</p>
        </div>
      </div>
    </div>

    <div class="group bg-white rounded-xl sm:rounded-2xl p-5 sm:p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 fade-in-up" style="animation-delay: 0.3s;">
      <div class="flex items-start">
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-3 sm:p-4 rounded-lg sm:rounded-xl group-hover:scale-110 transition duration-500 flex-shrink-0">
          <i class="fas fa-file-contract text-white text-lg sm:text-2xl"></i>
        </div>
        <div class="ml-4 sm:ml-5">
          <h4 class="font-bold text-base sm:text-lg lg:text-xl mb-2 sm:mb-3 text-gray-900">Legalitas Lengkap</h4>
          <p class="text-sm sm:text-base text-gray-600">Semua dokumen legal dan sertifikat dijamin aman, terpercaya, dan sudah terverifikasi</p>
        </div>
      </div>
    </div>

    <div class="group bg-white rounded-xl sm:rounded-2xl p-5 sm:p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 fade-in-up" style="animation-delay: 0.4s;">
      <div class="flex items-start">
        <div class="bg-gradient-to-br from-red-500 to-red-600 p-3 sm:p-4 rounded-lg sm:rounded-xl group-hover:scale-110 transition duration-500 flex-shrink-0">
          <i class="fas fa-headset text-white text-lg sm:text-2xl"></i>
        </div>
        <div class="ml-4 sm:ml-5">
          <h4 class="font-bold text-base sm:text-lg lg:text-xl mb-2 sm:mb-3 text-gray-900">Layanan After Sales</h4>
          <p class="text-sm sm:text-base text-gray-600">Dukungan penuh bahkan setelah transaksi selesai untuk kepuasan maksimal Anda</p>
        </div>
      </div>
    </div>

    <div class="group bg-white rounded-xl sm:rounded-2xl p-5 sm:p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 fade-in-up" style="animation-delay: 0.5s;">
      <div class="flex items-start">
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 p-3 sm:p-4 rounded-lg sm:rounded-xl group-hover:scale-110 transition duration-500 flex-shrink-0">
          <i class="fas fa-drafting-compass text-white text-lg sm:text-2xl"></i>
        </div>
        <div class="ml-4 sm:ml-5">
          <h4 class="font-bold text-base sm:text-lg lg:text-xl mb-2 sm:mb-3 text-gray-900">Desain Modern</h4>
          <p class="text-sm sm:text-base text-gray-600">Arsitektur kontemporer dengan konsep rumah masa kini yang fungsional dan estetis</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Testimonials Section -->
<div class="bg-gradient-to-br from-purple-600 via-pink-600 to-red-600 py-12 sm:py-16 lg:py-20 relative overflow-hidden">
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-10 left-10 w-64 sm:w-96 h-64 sm:h-96 bg-white rounded-full blur-3xl float-animation"></div>
    <div class="absolute bottom-10 right-10 w-56 sm:w-80 h-56 sm:h-80 bg-yellow-300 rounded-full blur-3xl float-animation" style="animation-delay: 2s;"></div>
  </div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="text-center mb-12 sm:mb-16 fade-in-up">
      <span class="inline-block px-3 sm:px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4 border border-white/30">
        <i class="fas fa-quote-left mr-2"></i>Testimoni Pelanggan
      </span>
      <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-3 sm:mb-4 px-4">Apa Kata Mereka?</h2>
      <p class="text-base sm:text-lg lg:text-xl text-white/90 max-w-3xl mx-auto px-4">Kepuasan pelanggan adalah prioritas utama kami</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
      <div class="bg-white/95 backdrop-blur-sm rounded-xl sm:rounded-2xl p-6 sm:p-8 shadow-2xl fade-in-up">
        <div class="flex items-center mb-4 sm:mb-6">
          <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-base sm:text-xl flex-shrink-0">
            BW
          </div>
          <div class="ml-3 sm:ml-4">
            <h4 class="font-bold text-gray-900 text-sm sm:text-base">Budi Wirawan</h4>
            <div class="flex text-yellow-400 text-xs sm:text-sm">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="text-sm sm:text-base text-gray-600 leading-relaxed italic">"Sangat puas dengan pelayanan dan kualitas rumah dari Natera. Proses KPR mudah dan tim sangat membantu. Recommended!"</p>
      </div>

      <div class="bg-white/95 backdrop-blur-sm rounded-xl sm:rounded-2xl p-6 sm:p-8 shadow-2xl fade-in-up" style="animation-delay: 0.1s;">
        <div class="flex items-center mb-4 sm:mb-6">
          <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold text-base sm:text-xl flex-shrink-0">
            SP
          </div>
          <div class="ml-3 sm:ml-4">
            <h4 class="font-bold text-gray-900 text-sm sm:text-base">Siti Purnama</h4>
            <div class="flex text-yellow-400 text-xs sm:text-sm">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="text-sm sm:text-base text-gray-600 leading-relaxed italic">"Lokasi strategis, desain modern, dan harga terjangkau. Keluarga kami sangat senang tinggal di cluster Natera Properti."</p>
      </div>

      <div class="bg-white/95 backdrop-blur-sm rounded-xl sm:rounded-2xl p-6 sm:p-8 shadow-2xl fade-in-up md:col-span-2 lg:col-span-1" style="animation-delay: 0.2s;">
        <div class="flex items-center mb-4 sm:mb-6">
          <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-bold text-base sm:text-xl flex-shrink-0">
            AR
          </div>
          <div class="ml-3 sm:ml-4">
            <h4 class="font-bold text-gray-900 text-sm sm:text-base">Ahmad Rizki</h4>
            <div class="flex text-yellow-400 text-xs sm:text-sm">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="text-sm sm:text-base text-gray-600 leading-relaxed italic">"Developer yang profesional dan terpercaya. After sales service juga sangat baik. Terima kasih Natera Properti!"</p>
      </div>
    </div>
  </div>
</div>

<!-- CTA Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
  <div class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl">
    <div class="absolute inset-0 opacity-10">
      <div class="absolute top-0 left-0 w-full h-full" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 30px 30px;"></div>
    </div>
    
    <div class="absolute top-10 right-10 w-48 sm:w-64 h-48 sm:h-64 bg-white/10 rounded-full blur-3xl float-animation"></div>
    <div class="absolute bottom-10 left-10 w-56 sm:w-80 h-56 sm:h-80 bg-yellow-300/20 rounded-full blur-3xl float-animation" style="animation-delay: 2s;"></div>
    
    <div class="relative z-10 px-6 py-12 sm:px-8 sm:py-16 md:px-12 md:py-20 lg:px-16 text-center">
      <div class="fade-in-up">
        <div class="inline-block px-4 sm:px-6 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white font-semibold mb-4 sm:mb-6 border border-white/30 text-xs sm:text-sm">
          <i class="fas fa-rocket mr-2"></i>Siap Memulai?
        </div>
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-4 sm:mb-6 leading-tight px-4">
          Wujudkan Hunian Impian Anda
          <span class="block text-yellow-300">Bersama Kami Hari Ini!</span>
        </h2>
        <p class="text-base sm:text-lg lg:text-xl text-white/90 mb-8 sm:mb-10 max-w-3xl mx-auto leading-relaxed px-4">
          Mari bergabung dengan ribuan keluarga bahagia yang telah mempercayai Natera Properti sebagai partner terbaik mereka
        </p>
        
        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center items-center px-4">
          <a href="#" class="group w-full sm:w-auto inline-flex items-center justify-center px-8 sm:px-10 py-4 sm:py-5 bg-white text-purple-600 rounded-xl text-base sm:text-lg font-bold hover:shadow-2xl transition transform hover:scale-105">
            <i class="fas fa-home mr-2 sm:mr-3 text-lg sm:text-xl"></i>
            Lihat Cluster Tersedia
            <i class="fas fa-arrow-right ml-2 sm:ml-3 transform group-hover:translate-x-2 transition"></i>
          </a>
          <a href="https://wa.me/6281234567890" class="group w-full sm:w-auto inline-flex items-center justify-center px-8 sm:px-10 py-4 sm:py-5 bg-transparent border-2 border-white text-white rounded-xl text-base sm:text-lg font-bold hover:bg-white hover:text-purple-600 transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-2 sm:mr-3 text-lg sm:text-xl"></i>
            Chat WhatsApp
            <i class="fas fa-arrow-right ml-2 sm:ml-3 transform group-hover:translate-x-2 transition"></i>
          </a>
        </div>
        
        <div class="mt-8 sm:mt-12 flex flex-wrap justify-center gap-4 sm:gap-6 lg:gap-8 text-white/80 text-xs sm:text-sm lg:text-base px-4">
          <div class="flex items-center">
            <i class="fas fa-shield-alt text-lg sm:text-xl lg:text-2xl mr-2 sm:mr-3"></i>
            <span>Legal Terpercaya</span>
          </div>
          <div class="flex items-center">
            <i class="fas fa-award text-lg sm:text-xl lg:text-2xl mr-2 sm:mr-3"></i>
            <span>Kualitas Terjamin</span>
          </div>
          <div class="flex items-center">
            <i class="fas fa-handshake text-lg sm:text-xl lg:text-2xl mr-2 sm:mr-3"></i>
            <span>Pelayanan Prima</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white pt-12 sm:pt-16 lg:pt-20 pb-8 sm:pb-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 lg:gap-12 mb-12 sm:mb-16">
      <div class="sm:col-span-2 lg:col-span-1">
        <div class="flex items-center mb-4 sm:mb-6">
          <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl flex items-center justify-center mr-3 pulse-glow flex-shrink-0">
            <i class="fas fa-building text-white text-xl sm:text-2xl"></i>
          </div>
          <h3 class="text-xl sm:text-2xl font-bold">Natera Properti</h3>
        </div>
        <p class="text-sm sm:text-base text-gray-400 mb-4 sm:mb-6 leading-relaxed">Wujudkan hunian impian Anda bersama developer terpercaya dengan pengalaman lebih dari 10 tahun</p>
        <div class="flex space-x-3">
          <a href="#" class="w-10 h-10 sm:w-11 sm:h-11 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-facebook-f text-sm sm:text-base"></i>
          </a>
          <a href="#" class="w-10 h-10 sm:w-11 sm:h-11 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-instagram text-sm sm:text-base"></i>
          </a>
          <a href="#" class="w-10 h-10 sm:w-11 sm:h-11 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-youtube text-sm sm:text-base"></i>
          </a>
          <a href="#" class="w-10 h-10 sm:w-11 sm:h-11 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-linkedin-in text-sm sm:text-base"></i>
          </a>
        </div>
      </div>
      
      <div>
        <h4 class="text-base sm:text-lg font-bold mb-4 sm:mb-6 flex items-center">
          <i class="fas fa-link mr-2 text-purple-500"></i>Quick Links
        </h4>
        <ul class="space-y-2 sm:space-y-3">
          <li><a href="#" class="text-sm sm:text-base text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Beranda</a></li>
          <li><a href="#" class="text-sm sm:text-base text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Tentang Kami</a></li>
          <li><a href="#" class="text-sm sm:text-base text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Daftar Cluster</a></li>
          <li><a href="#" class="text-sm sm:text-base text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Galeri</a></li>
          <li><a href="#" class="text-sm sm:text-base text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Kontak</a></li>
        </ul>
      </div>
      
      <div>
        <h4 class="text-base sm:text-lg font-bold mb-4 sm:mb-6 flex items-center">
          <i class="fas fa-headset mr-2 text-purple-500"></i>Hubungi Kami
        </h4>
        <ul class="space-y-3 sm:space-y-4 text-gray-400">
          <li class="flex items-start">
            <i class="fas fa-envelope mt-1 mr-3 text-purple-500 flex-shrink-0"></i>
            <div>
              <div class="text-xs text-gray-500 mb-1">Email</div>
              <a href="mailto:info@nateraproperti.com" class="text-sm sm:text-base hover:text-white transition break-all">info@nateraproperti.com</a>
            </div>
          </li>
          <li class="flex items-start">
            <i class="fas fa-phone mt-1 mr-3 text-purple-500 flex-shrink-0"></i>
            <div>
              <div class="text-xs text-gray-500 mb-1">Telepon</div>
              <a href="tel:02112345678" class="text-sm sm:text-base hover:text-white transition">(021) 1234-5678</a>
            </div>
          </li>
          <li class="flex items-start">
            <i class="fab fa-whatsapp mt-1 mr-3 text-purple-500 flex-shrink-0"></i>
            <div>
              <div class="text-xs text-gray-500 mb-1">WhatsApp</div>
              <a href="https://wa.me/6281234567890" class="text-sm sm:text-base hover:text-white transition">0812-3456-7890</a>
            </div>
          </li>
        </ul>
      </div>
      
      <div>
        <h4 class="text-base sm:text-lg font-bold mb-4 sm:mb-6 flex items-center">
          <i class="fas fa-bell mr-2 text-purple-500"></i>Newsletter
        </h4>
        <p class="text-xs sm:text-sm text-gray-400 mb-3 sm:mb-4">Dapatkan update promo dan cluster terbaru</p>
        <form class="space-y-3">
          <input type="email" placeholder="Email Anda" class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gray-800 border border-gray-700 rounded-xl focus:border-purple-500 focus:outline-none transition text-xs sm:text-sm text-white placeholder-gray-500">
          <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-2 sm:py-3 rounded-xl hover:shadow-lg transition transform hover:scale-105 text-xs sm:text-sm">
            <i class="fas fa-paper-plane mr-2"></i>Subscribe
          </button>
        </form>
      </div>
    </div>
    
    <div class="border-t border-gray-800 pt-6 sm:pt-8">
      <div class="flex flex-col md:flex-row justify-between items-center text-gray-400 text-xs sm:text-sm space-y-4 md:space-y-0">
        <p class="text-center md:text-left">&copy; 2026 Natera Properti. All Rights Reserved.</p>
        <div class="flex flex-wrap justify-center gap-4 sm:gap-6">
          <a href="#" class="hover:text-white transition">Privacy Policy</a>
          <a href="#" class="hover:text-white transition">Terms of Service</a>
          <a href="#" class="hover:text-white transition">Sitemap</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script>
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0) translateX(0)';
      }
    });
  }, observerOptions);

  document.querySelectorAll('.fade-in-up, .fade-in-left, .fade-in-right').forEach(el => {
    el.style.opacity = '0';
    if (el.classList.contains('fade-in-left')) {
      el.style.transform = 'translateX(-40px)';
    } else if (el.classList.contains('fade-in-right')) {
      el.style.transform = 'translateX(40px)';
    } else {
      el.style.transform = 'translateY(40px)';
    }
    observer.observe(el);
  });

  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
</script>

</body>
</html>