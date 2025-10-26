<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri - Natera Properti</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes fadeInScale {
      from {
        opacity: 0;
        transform: scale(0.9);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    
    @keyframes shimmer {
      0% { background-position: -1000px 0; }
      100% { background-position: 1000px 0; }
    }
    
    .fade-in-up {
      animation: fadeInUp 0.8s ease-out forwards;
    }
    
    .fade-in-scale {
      animation: fadeInScale 0.6s ease-out forwards;
    }
    
    .float-animation {
      animation: float 6s ease-in-out infinite;
    }
    
    .gradient-text {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .glass-effect {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 1.5rem;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .gallery-item:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .gallery-item img {
      transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .gallery-item:hover img {
      transform: scale(1.15);
    }
    
    .gallery-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
      opacity: 0;
      transition: opacity 0.4s ease;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 1.5rem;
    }
    
    .gallery-item:hover .gallery-overlay {
      opacity: 1;
    }
    
    .shimmer-effect {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      animation: shimmer 2s infinite;
    }
    
    .modal-backdrop {
      backdrop-filter: blur(10px);
      animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    .modal-image {
      animation: zoomIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    @keyframes zoomIn {
      from {
        opacity: 0;
        transform: scale(0.8);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    
    .filter-btn {
      transition: all 0.3s ease;
    }
    
    .filter-btn.active {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      transform: scale(1.05);
    }
    
    /* Masonry Grid */
    .masonry-grid {
      column-count: 4;
      column-gap: 1.5rem;
    }
    
    @media (max-width: 1280px) {
      .masonry-grid { column-count: 3; }
    }
    
    @media (max-width: 768px) {
      .masonry-grid { column-count: 2; }
    }
    
    @media (max-width: 640px) {
      .masonry-grid { column-count: 1; }
    }
    
    .masonry-item {
      break-inside: avoid;
      margin-bottom: 1.5rem;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50">

<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 pt-32 pb-24 mt-20 overflow-hidden">
  <!-- Animated Background -->
  <div class="absolute inset-0 opacity-20">
    <div class="absolute top-20 left-10 w-96 h-96 bg-white rounded-full blur-3xl float-animation"></div>
    <div class="absolute bottom-20 right-10 w-80 h-80 bg-yellow-300 rounded-full blur-3xl float-animation" style="animation-delay: 2s;"></div>
    <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-blue-300 rounded-full blur-3xl float-animation" style="animation-delay: 4s;"></div>
  </div>
  
  <!-- Grid Pattern -->
  <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <div class="fade-in-up">
      <span class="inline-flex items-center px-6 py-2 mb-6 text-sm font-semibold text-white bg-white/20 backdrop-blur-sm rounded-full border border-white/30">
        <i class="fas fa-camera mr-2"></i>Visual Portfolio
      </span>
      <h1 class="text-6xl md:text-7xl font-extrabold text-white mb-6 leading-tight">
        Galeri
        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-pink-300 to-purple-300">Proyek Kami</span>
      </h1>
      <p class="text-xl md:text-2xl text-white/90 mb-8 max-w-4xl mx-auto leading-relaxed">
        Jelajahi keindahan dan kualitas hunian yang telah kami bangun untuk ribuan keluarga bahagia
      </p>
      
      <!-- Stats -->
      <div class="flex justify-center gap-8 flex-wrap mt-12">
        <div class="glass-effect rounded-2xl px-8 py-4">
          <div class="text-3xl font-bold text-white mb-1">
            <?php 
            $total_photos = $conn->query("SELECT COUNT(*) as total FROM galeri")->fetch_assoc()['total'];
            echo $total_photos > 0 ? $total_photos . '+' : '0';
            ?>
          </div>
          <div class="text-white/80 text-sm">Foto Proyek</div>
        </div>
        <div class="glass-effect rounded-2xl px-8 py-4">
          <div class="text-3xl font-bold text-white mb-1">25+</div>
          <div class="text-white/80 text-sm">Cluster</div>
        </div>
        <div class="glass-effect rounded-2xl px-8 py-4">
          <div class="text-3xl font-bold text-white mb-1">HD</div>
          <div class="text-white/80 text-sm">Quality</div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Wave Divider -->
  <div class="absolute bottom-0 left-0 w-full">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 120L60 105C120 90 240 60 360 52.5C480 45 600 60 720 67.5C840 75 960 75 1080 67.5C1200 60 1320 45 1380 37.5L1440 30V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="url(#paint0_linear)" fill-opacity="0.2"/>
      <path d="M0 120L60 112.5C120 105 240 90 360 82.5C480 75 600 75 720 78.75C840 82.5 960 90 1080 93.75C1200 97.5 1320 97.5 1380 97.5H1440V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F9FAFB"/>
      <defs>
        <linearGradient id="paint0_linear" x1="720" y1="30" x2="720" y2="120" gradientUnits="userSpaceOnUse">
          <stop stop-color="white" stop-opacity="0.3"/>
          <stop offset="1" stop-color="white" stop-opacity="0"/>
        </linearGradient>
      </defs>
    </svg>
  </div>
</div>

<!-- Filter Tabs -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20 mb-12">
  <div class="glass-effect rounded-3xl shadow-2xl p-6">
    <div class="flex flex-wrap justify-center gap-3">
      <button class="filter-btn active px-6 py-3 rounded-xl font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200" data-filter="all">
        <i class="fas fa-th mr-2"></i>Semua Foto
      </button>
      <button class="filter-btn px-6 py-3 rounded-xl font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200" data-filter="exterior">
        <i class="fas fa-home mr-2"></i>Eksterior
      </button>
      <button class="filter-btn px-6 py-3 rounded-xl font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200" data-filter="interior">
        <i class="fas fa-couch mr-2"></i>Interior
      </button>
      <button class="filter-btn px-6 py-3 rounded-xl font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200" data-filter="facilities">
        <i class="fas fa-swimming-pool mr-2"></i>Fasilitas
      </button>
      <button class="filter-btn px-6 py-3 rounded-xl font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200" data-filter="progress">
        <i class="fas fa-hard-hat mr-2"></i>Progress
      </button>
    </div>
  </div>
</div>

<!-- Gallery Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
  <?php
  $result = $conn->query("SELECT * FROM galeri ORDER BY id DESC");
  if ($result->num_rows > 0):
  ?>
  
  <!-- View Toggle -->
  <div class="flex justify-end mb-8 gap-3">
    <button id="gridView" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-semibold">
      <i class="fas fa-th"></i> Grid
    </button>
    <button id="masonryView" class="px-4 py-2 bg-white text-gray-700 rounded-lg font-semibold border-2 border-gray-200">
      <i class="fas fa-th-large"></i> Masonry
    </button>
  </div>
  
  <!-- Grid Layout -->
  <div id="gridLayout" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <?php 
    $delay = 0;
    while ($g = $result->fetch_assoc()): 
      $delay += 0.05;
    ?>
    <div class="gallery-item fade-in-scale" style="animation-delay: <?= $delay ?>s;" data-category="all">
      <div class="aspect-square relative">
        <img 
          src="uploads/cluster/<?= htmlspecialchars($g['file']) ?>" 
          alt="Galeri Natera Properti"
          class="w-full h-full object-cover"
          onclick="openModal('<?= htmlspecialchars($g['file']) ?>')"
          loading="lazy"
        >
        <div class="gallery-overlay">
          <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
            <div class="flex items-center justify-between mb-3">
              <span class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-white text-xs font-semibold border border-white/30">
                <i class="fas fa-image mr-1"></i>HD Quality
              </span>
              <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition border border-white/30">
                <i class="fas fa-expand-alt"></i>
              </button>
            </div>
            <p class="text-white font-semibold mb-1">Natera Properti</p>
            <p class="text-white/80 text-sm">Premium Housing Project</p>
          </div>
        </div>
        <div class="shimmer-effect opacity-0 group-hover:opacity-100"></div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
  
  <!-- Masonry Layout (Hidden by default) -->
  <div id="masonryLayout" class="masonry-grid hidden">
    <?php 
    $result->data_seek(0);
    $delay = 0;
    while ($g = $result->fetch_assoc()): 
      $delay += 0.05;
    ?>
    <div class="masonry-item gallery-item fade-in-scale" style="animation-delay: <?= $delay ?>s;" data-category="all">
      <div class="relative">
        <img 
          src="uploads/cluster/<?= htmlspecialchars($g['file']) ?>" 
          alt="Galeri Natera Properti"
          class="w-full rounded-2xl"
          onclick="openModal('<?= htmlspecialchars($g['file']) ?>')"
          loading="lazy"
        >
        <div class="gallery-overlay rounded-2xl">
          <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
            <div class="flex items-center justify-between mb-3">
              <span class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-white text-xs font-semibold border border-white/30">
                <i class="fas fa-image mr-1"></i>HD Quality
              </span>
              <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition border border-white/30">
                <i class="fas fa-expand-alt"></i>
              </button>
            </div>
            <p class="text-white font-semibold mb-1">Natera Properti</p>
            <p class="text-white/80 text-sm">Premium Housing Project</p>
          </div>
        </div>
        <div class="shimmer-effect opacity-0 group-hover:opacity-100"></div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
  
  <?php else: ?>
  <!-- Empty State -->
  <div class="text-center py-20">
    <div class="fade-in-up">
      <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-purple-100 to-pink-100 rounded-3xl flex items-center justify-center transform rotate-12">
        <i class="fas fa-images text-6xl text-purple-500 transform -rotate-12"></i>
      </div>
      <h3 class="text-3xl font-bold gradient-text mb-4">Belum Ada Galeri</h3>
      <p class="text-xl text-gray-600 mb-8 max-w-md mx-auto">Galeri proyek akan segera ditambahkan. Nantikan foto-foto menarik dari proyek kami!</p>
      <a href="cluster.php" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold rounded-xl hover:shadow-2xl transition transform hover:scale-105">
        <i class="fas fa-home mr-2"></i>Lihat Cluster Tersedia
      </a>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Modal untuk preview gambar -->
<div id="imageModal" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4 modal-backdrop" onclick="closeModal()">
  <div class="relative max-w-7xl w-full">
    <button onclick="closeModal()" class="absolute -top-16 right-0 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/20 transition border border-white/20 z-10">
      <i class="fas fa-times text-xl"></i>
    </button>
    
    <button id="prevBtn" class="hidden absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/20 transition border border-white/20 z-10">
      <i class="fas fa-chevron-left"></i>
    </button>
    <button id="nextBtn" class="hidden absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/20 transition border border-white/20 z-10">
      <i class="fas fa-chevron-right"></i>
    </button>
    
    <div class="flex items-center justify-center">
      <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl modal-image" onclick="event.stopPropagation()">
    </div>
    
    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-8 rounded-b-2xl">
      <div class="flex items-center justify-between text-white">
        <div>
          <p class="font-semibold text-lg mb-1">Natera Properti</p>
          <p class="text-white/80 text-sm">Premium Housing Project</p>
        </div>
        <div class="flex gap-2">
          <button class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center hover:bg-white/20 transition">
            <i class="fas fa-download"></i>
          </button>
          <button class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center hover:bg-white/20 transition">
            <i class="fas fa-share-alt"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const gridViewBtn = document.getElementById('gridView');
const masonryViewBtn = document.getElementById('masonryView');
const gridLayout = document.getElementById('gridLayout');
const masonryLayout = document.getElementById('masonryLayout');

gridViewBtn?.addEventListener('click', () => {
  gridLayout.classList.remove('hidden');
  masonryLayout.classList.add('hidden');
  gridViewBtn.classList.add('bg-gradient-to-r', 'from-purple-600', 'to-pink-600', 'text-white');
  gridViewBtn.classList.remove('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
  masonryViewBtn.classList.remove('bg-gradient-to-r', 'from-purple-600', 'to-pink-600', 'text-white');
  masonryViewBtn.classList.add('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
});

masonryViewBtn?.addEventListener('click', () => {
  gridLayout.classList.add('hidden');
  masonryLayout.classList.remove('hidden');
  masonryViewBtn.classList.add('bg-gradient-to-r', 'from-purple-600', 'to-pink-600', 'text-white');
  masonryViewBtn.classList.remove('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
  gridViewBtn.classList.remove('bg-gradient-to-r', 'from-purple-600', 'to-pink-600', 'text-white');
  gridViewBtn.classList.add('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
});

const filterButtons = document.querySelectorAll('.filter-btn');
filterButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    filterButtons.forEach(b => {
      b.classList.remove('active');
      b.classList.add('bg-gray-100', 'text-gray-700');
      b.classList.remove('bg-gradient-to-r', 'from-purple-600', 'to-pink-600', 'text-white');
    });
    btn.classList.add('active');
  });
});

let currentImageIndex = 0;
let allImages = [];

function openModal(imageSrc) {
  const modal = document.getElementById('imageModal');
  const modalImage = document.getElementById('modalImage');
  
  allImages = Array.from(document.querySelectorAll('.gallery-item img')).map(img => img.src);
  currentImageIndex = allImages.findIndex(src => src.includes(imageSrc));
  
  modalImage.src = 'uploads/cluster/' + imageSrc;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  document.body.style.overflow = 'hidden';
  
  if (allImages.length > 1) {
    document.getElementById('prevBtn').classList.remove('hidden');
    document.getElementById('nextBtn').classList.remove('hidden');
  }
}

function closeModal() {
  const modal = document.getElementById('imageModal');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
  document.body.style.overflow = 'auto';
}

document.getElementById('prevBtn')?.addEventListener('click', (e) => {
  e.stopPropagation();
  currentImageIndex = (currentImageIndex - 1 + allImages.length) % allImages.length;
  document.getElementById('modalImage').src = allImages[currentImageIndex];
});

document.getElementById('nextBtn')?.addEventListener('click', (e) => {
  e.stopPropagation();
  currentImageIndex = (currentImageIndex + 1) % allImages.length;
  document.getElementById('modalImage').src = allImages[currentImageIndex];
});

document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape') {
    closeModal();
  } else if (event.key === 'ArrowLeft') {
    document.getElementById('prevBtn')?.click();
  } else if (event.key === 'ArrowRight') {
    document.getElementById('nextBtn')?.click();
  }
});

const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'scale(1)';
    }
  });
}, observerOptions);

document.querySelectorAll('.fade-in-scale').forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'scale(0.9)';
  observer.observe(el);
});

document.querySelectorAll('.fade-in-up').forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(30px)';
  observer.observe(el);
});
</script>

<!-- CTA Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
  <div class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl overflow-hidden shadow-2xl">
    <div class="absolute inset-0 opacity-10">
      <div class="absolute top-10 right-10 w-64 h-64 bg-white rounded-full blur-3xl float-animation"></div>
      <div class="absolute bottom-10 left-10 w-80 h-80 bg-yellow-300 rounded-full blur-3xl float-animation" style="animation-delay: 2s;"></div>
    </div>
    
    <div class="relative z-10 px-8 py-16 md:px-16 md:py-20 text-center">
      <div class="fade-in-up">
        <div class="inline-block px-6 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white font-semibold mb-6 border border-white/30">
          <i class="fas fa-heart mr-2"></i>Tertarik dengan Proyek Kami?
        </div>
        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6 leading-tight">
          Lihat Langsung
          <span class="block text-yellow-300">Unit Show Kami!</span>
        </h2>
        <p class="text-xl text-white/90 mb-10 max-w-3xl mx-auto leading-relaxed">
          Hubungi kami untuk jadwal site visit dan dapatkan penawaran terbaik khusus untuk Anda
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
          <a href="cluster.php" class="group inline-flex items-center px-10 py-5 bg-white text-purple-600 rounded-xl text-lg font-bold hover:shadow-2xl transition transform hover:scale-105">
            <i class="fas fa-home mr-3 text-xl"></i>
            Lihat Cluster
            <i class="fas fa-arrow-right ml-3 transform group-hover:translate-x-2 transition"></i>
          </a>
          <a href="https://wa.me/6281234567890" class="group inline-flex items-center px-10 py-5 bg-transparent border-2 border-white text-white rounded-xl text-lg font-bold hover:bg-white hover:text-purple-600 transition transform hover:scale-105">
            <i class="fab fa-whatsapp mr-3 text-xl"></i>
            Chat WhatsApp
            <i class="fas fa-arrow-right ml-3 transform group-hover:translate-x-2 transition"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modern Footer -->
<footer class="bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 text-white pt-20 pb-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
      <!-- Company Info -->
      <div class="space-y-6">
        <div class="flex items-center space-x-3">
          <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
            <i class="fas fa-home text-2xl"></i>
          </div>
          <div>
            <h3 class="text-2xl font-bold">Natera</h3>
            <p class="text-purple-300 text-sm">Premium Property</p>
          </div>
        </div>
        <p class="text-gray-300 leading-relaxed">
          Mewujudkan hunian impian keluarga Indonesia dengan kualitas terbaik dan lokasi strategis.
        </p>
        <div class="flex space-x-4">
          <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center hover:bg-white/20 transition">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center hover:bg-white/20 transition">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center hover:bg-white/20 transition">
            <i class="fab fa-youtube"></i>
          </a>
          <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center hover:bg-white/20 transition">
            <i class="fab fa-tiktok"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="text-xl font-bold mb-6 flex items-center">
          <i class="fas fa-link mr-2 text-purple-400"></i>
          Link Cepat
        </h4>
        <ul class="space-y-3">
          <li>
            <a href="index.php" class="text-gray-300 hover:text-white transition flex items-center group">
              <i class="fas fa-chevron-right mr-2 text-purple-400 transform group-hover:translate-x-1 transition"></i>
              Beranda
            </a>
          </li>
          <li>
            <a href="cluster.php" class="text-gray-300 hover:text-white transition flex items-center group">
              <i class="fas fa-chevron-right mr-2 text-purple-400 transform group-hover:translate-x-1 transition"></i>
              Cluster
            </a>
          </li>
          <li>
            <a href="galeri.php" class="text-gray-300 hover:text-white transition flex items-center group">
              <i class="fas fa-chevron-right mr-2 text-purple-400 transform group-hover:translate-x-1 transition"></i>
              Galeri
            </a>
          </li>
          <li>
            <a href="tentang.php" class="text-gray-300 hover:text-white transition flex items-center group">
              <i class="fas fa-chevron-right mr-2 text-purple-400 transform group-hover:translate-x-1 transition"></i>
              Tentang Kami
            </a>
          </li>
          <li>
            <a href="kontak.php" class="text-gray-300 hover:text-white transition flex items-center group">
              <i class="fas fa-chevron-right mr-2 text-purple-400 transform group-hover:translate-x-1 transition"></i>
              Kontak
            </a>
          </li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h4 class="text-xl font-bold mb-6 flex items-center">
          <i class="fas fa-phone mr-2 text-purple-400"></i>
          Hubungi Kami
        </h4>
        <ul class="space-y-4">
          <li class="flex items-start">
            <i class="fas fa-map-marker-alt text-purple-400 mt-1 mr-3"></i>
            <span class="text-gray-300">Jl. Raya Serang - Cilegon KM 8, Banten</span>
          </li>
          <li class="flex items-start">
            <i class="fas fa-phone-alt text-purple-400 mt-1 mr-3"></i>
            <div>
              <a href="tel:+6281234567890" class="text-gray-300 hover:text-white transition block">+62 812-3456-7890</a>
              <a href="tel:+6287654321098" class="text-gray-300 hover:text-white transition block">+62 876-5432-1098</a>
            </div>
          </li>
          <li class="flex items-start">
            <i class="fas fa-envelope text-purple-400 mt-1 mr-3"></i>
            <a href="mailto:info@nateraproperti.com" class="text-gray-300 hover:text-white transition">
              info@nateraproperti.com
            </a>
          </li>
          <li class="flex items-start">
            <i class="fab fa-whatsapp text-purple-400 mt-1 mr-3"></i>
            <a href="https://wa.me/6281234567890" class="text-gray-300 hover:text-white transition">
              WhatsApp Customer Service
            </a>
          </li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div>
        <h4 class="text-xl font-bold mb-6 flex items-center">
          <i class="fas fa-envelope-open-text mr-2 text-purple-400"></i>
          Newsletter
        </h4>
        <p class="text-gray-300 mb-6">
          Dapatkan info promo dan update terbaru langsung ke email Anda!
        </p>
        <form class="space-y-3">
          <div class="relative">
            <input 
              type="email" 
              placeholder="Email Anda" 
              class="w-full px-4 py-3 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500"
            >
          </div>
          <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-semibold hover:shadow-lg transition transform hover:scale-105">
            <i class="fas fa-paper-plane mr-2"></i>
            Subscribe
          </button>
        </form>
        <div class="mt-6 flex items-center space-x-2 text-sm text-gray-400">
          <i class="fas fa-lock"></i>
          <span>Data Anda aman bersama kami</span>
        </div>
      </div>
    </div>

    <!-- Bottom Footer -->
    <div class="border-t border-white/10 pt-8">
      <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
        <div class="text-gray-400 text-sm text-center md:text-left">
          <p>&copy; 2025 Natera Properti. All rights reserved.</p>
          <p class="mt-1">Made with <i class="fas fa-heart text-red-500 mx-1"></i> in Indonesia</p>
        </div>
        <div class="flex space-x-6 text-sm">
          <a href="#" class="text-gray-400 hover:text-white transition">Privacy Policy</a>
          <span class="text-gray-600">|</span>
          <a href="#" class="text-gray-400 hover:text-white transition">Terms of Service</a>
          <span class="text-gray-600">|</span>
          <a href="#" class="text-gray-400 hover:text-white transition">Sitemap</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/6281234567890" class="fixed bottom-8 right-8 w-16 h-16 bg-green-500 text-white rounded-full shadow-2xl flex items-center justify-center hover:bg-green-600 transition transform hover:scale-110 z-40 group">
  <i class="fab fa-whatsapp text-3xl"></i>
  <span class="absolute right-full mr-4 bg-white text-gray-800 px-4 py-2 rounded-lg shadow-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
    Chat dengan Kami!
  </span>
</a>

<!-- Scroll to Top Button -->
<button id="scrollTop" class="fixed bottom-24 right-8 w-12 h-12 bg-purple-600 text-white rounded-full shadow-lg hidden items-center justify-center hover:bg-purple-700 transition transform hover:scale-110 z-40">
  <i class="fas fa-arrow-up"></i>
</button>

<script>
// Scroll to Top Functionality
const scrollTopBtn = document.getElementById('scrollTop');

window.addEventListener('scroll', () => {
  if (window.pageYOffset > 300) {
    scrollTopBtn.classList.remove('hidden');
    scrollTopBtn.classList.add('flex');
  } else {
    scrollTopBtn.classList.add('hidden');
    scrollTopBtn.classList.remove('flex');
  }
});

scrollTopBtn?.addEventListener('click', () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});

// Prevent right-click on images (optional protection)
document.querySelectorAll('.gallery-item img').forEach(img => {
  img.addEventListener('contextmenu', (e) => {
    e.preventDefault();
    return false;
  });
});
</script>

</body>
</html>