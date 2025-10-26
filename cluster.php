<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Cluster - Natera Properti</title>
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
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    
    .fade-in-up {
      animation: fadeInUp 0.8s ease-out forwards;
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
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .hover-lift {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .hover-lift:hover {
      transform: translateY(-12px) scale(1.02);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .image-overlay {
      position: relative;
      overflow: hidden;
    }
    
    .image-overlay::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s;
      z-index: 1;
    }
    
    .image-overlay:hover::before {
      left: 100%;
    }
    
    .card-badge {
      position: absolute;
      top: 20px;
      right: 20px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      z-index: 2;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 min-h-screen">

<?php include 'navbar.php'; ?>

<!-- Hero Header dengan Parallax Effect -->
<div class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 pt-32 pb-24 mt-20 overflow-hidden">
  <!-- Decorative Elements -->
  <div class="absolute top-0 left-0 w-full h-full opacity-20">
    <div class="absolute top-20 left-10 w-72 h-72 bg-white rounded-full blur-3xl float-animation"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-300 rounded-full blur-3xl float-animation" style="animation-delay: 2s;"></div>
  </div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <div class="fade-in-up">
      <span class="inline-block px-6 py-2 mb-6 text-sm font-semibold text-white glass-effect rounded-full">
        <i class="fas fa-home mr-2"></i>Premium Property Collection
      </span>
      <h1 class="text-6xl md:text-7xl font-extrabold text-white mb-6 leading-tight">
        Daftar Cluster
        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-pink-300">Eksklusif</span>
      </h1>
      <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto leading-relaxed">
        Temukan hunian impian dengan desain modern, fasilitas lengkap, dan lokasi strategis yang sempurna untuk keluarga Anda
      </p>
      
      <!-- Stats Counter -->
      <div class="grid grid-cols-3 gap-6 max-w-2xl mx-auto mt-12">
        <div class="glass-effect rounded-2xl p-6 hover-lift">
          <div class="text-4xl font-bold text-white mb-2">
            <?php echo $conn->query("SELECT COUNT(*) as total FROM cluster")->fetch_assoc()['total']; ?>+
          </div>
          <div class="text-blue-200 text-sm">Cluster Tersedia</div>
        </div>
        <div class="glass-effect rounded-2xl p-6 hover-lift">
          <div class="text-4xl font-bold text-white mb-2">500+</div>
          <div class="text-blue-200 text-sm">Unit Terjual</div>
        </div>
        <div class="glass-effect rounded-2xl p-6 hover-lift">
          <div class="text-4xl font-bold text-white mb-2">98%</div>
          <div class="text-blue-200 text-sm">Kepuasan</div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Wave Divider -->
  <div class="absolute bottom-0 left-0 w-full">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="url(#paint0_linear)" fill-opacity="0.2"/>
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

<!-- Filter & Search Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20 mb-12">
  <div class="bg-white rounded-3xl shadow-2xl p-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div class="relative">
        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input type="text" placeholder="Cari cluster..." class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition">
      </div>
      <select class="px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition">
        <option>Harga</option>
        <option>Termurah</option>
        <option>Termahal</option>
      </select>
      <select class="px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none transition">
        <option>Lokasi</option>
        <option>Jakarta</option>
        <option>Bogor</option>
        <option>Tangerang</option>
      </select>
      <button class="bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-3 rounded-xl hover:shadow-lg transition transform hover:scale-105">
        <i class="fas fa-filter mr-2"></i>Filter
      </button>
    </div>
  </div>
</div>

<!-- Cluster Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php
    $result = $conn->query("SELECT * FROM cluster ORDER BY id DESC");
    $delay = 0;
    while ($c = $result->fetch_assoc()):
      $delay += 0.1;
    ?>
    <div class="fade-in-up hover-lift bg-white rounded-3xl overflow-hidden shadow-xl" style="animation-delay: <?= $delay ?>s;">
      <!-- Image with Overlay Effect -->
      <div class="relative h-72 image-overlay">
        <img src="uploads/cluster/<?= $c['foto_utama'] ?>" 
             class="w-full h-full object-cover transform transition duration-700 hover:scale-110" 
             alt="<?= htmlspecialchars($c['nama_cluster']) ?>">
        
        <!-- Badge -->
        <div class="card-badge">
          <i class="fas fa-star mr-1"></i>Premium
        </div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-70"></div>
        
        <!-- Title on Image -->
        <div class="absolute bottom-0 left-0 right-0 p-6">
          <h3 class="text-2xl font-bold text-white mb-2"><?= htmlspecialchars($c['nama_cluster']) ?></h3>
          <div class="flex items-center text-white/90 text-sm">
            <i class="fas fa-map-marker-alt mr-2"></i>
            <span>Jakarta Selatan</span>
          </div>
        </div>
      </div>
      
      <!-- Card Content -->
      <div class="p-6">
        <!-- Description -->
        <p class="text-gray-600 mb-6 leading-relaxed line-clamp-3">
          <?= htmlspecialchars(substr($c['deskripsi'], 0, 120)) ?>...
        </p>
        
        <!-- Features -->
        <div class="grid grid-cols-3 gap-3 mb-6">
          <div class="text-center p-3 bg-purple-50 rounded-xl">
            <i class="fas fa-bed text-purple-600 text-xl mb-2"></i>
            <div class="text-xs text-gray-600">3-4 Kamar</div>
          </div>
          <div class="text-center p-3 bg-blue-50 rounded-xl">
            <i class="fas fa-bath text-blue-600 text-xl mb-2"></i>
            <div class="text-xs text-gray-600">2-3 Bath</div>
          </div>
          <div class="text-center p-3 bg-green-50 rounded-xl">
            <i class="fas fa-car text-green-600 text-xl mb-2"></i>
            <div class="text-xs text-gray-600">Carport</div>
          </div>
        </div>
        
        <!-- Price & CTA -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
          <div>
            <div class="text-xs text-gray-500 mb-1">Mulai dari</div>
            <div class="text-2xl font-bold gradient-text">Rp 850jt</div>
          </div>
          <a href="detail-cluster.php?id=<?= $c['id'] ?>" 
             class="group relative px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-xl overflow-hidden transition-all hover:shadow-xl transform hover:scale-105">
            <span class="relative z-10 flex items-center">
              Detail
              <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition"></i>
            </span>
            <div class="absolute inset-0 bg-gradient-to-r from-pink-600 to-purple-600 opacity-0 group-hover:opacity-100 transition"></div>
          </a>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- CTA Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
  <div class="bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 rounded-3xl p-12 text-center relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
      <div class="absolute top-10 left-10 w-64 h-64 bg-white rounded-full blur-3xl"></div>
      <div class="absolute bottom-10 right-10 w-80 h-80 bg-yellow-300 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10">
      <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Tidak Menemukan yang Anda Cari?</h2>
      <p class="text-xl text-white/90 mb-8">Hubungi kami untuk konsultasi gratis dan temukan cluster yang sempurna</p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="https://wa.me/6281234567890" class="inline-flex items-center px-8 py-4 bg-white text-purple-600 font-bold rounded-xl hover:shadow-2xl transition transform hover:scale-105">
          <i class="fab fa-whatsapp text-2xl mr-3"></i>
          Chat WhatsApp
        </a>
        <a href="tel:02112345678" class="inline-flex items-center px-8 py-4 bg-white/20 text-white font-bold rounded-xl hover:bg-white/30 transition backdrop-blur-sm">
          <i class="fas fa-phone text-xl mr-3"></i>
          Hubungi Kami
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Modern Footer -->
<footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white pt-16 pb-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
      <!-- Brand -->
      <div>
        <div class="flex items-center mb-6">
          <div class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl flex items-center justify-center mr-3">
            <i class="fas fa-building text-white text-xl"></i>
          </div>
          <h3 class="text-2xl font-bold">Natera Properti</h3>
        </div>
        <p class="text-gray-400 mb-6 leading-relaxed">Wujudkan hunian impian Anda bersama developer terpercaya dengan pengalaman lebih dari 10 tahun</p>
        <div class="flex space-x-3">
          <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-youtube"></i>
          </a>
          <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-110">
            <i class="fab fa-linkedin-in"></i>
          </a>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div>
        <h4 class="text-lg font-bold mb-6 flex items-center">
          <i class="fas fa-link mr-2 text-purple-500"></i>Quick Links
        </h4>
        <ul class="space-y-3">
          <li><a href="index.php" class="text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Beranda</a></li>
          <li><a href="tentang.php" class="text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Tentang Kami</a></li>
          <li><a href="cluster.php" class="text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Daftar Cluster</a></li>
          <li><a href="galeri.php" class="text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Galeri</a></li>
          <li><a href="kontak.php" class="text-gray-400 hover:text-white hover:pl-2 transition-all flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-purple-500"></i>Kontak</a></li>
        </ul>
      </div>
      
      <!-- Contact Info -->
      <div>
        <h4 class="text-lg font-bold mb-6 flex items-center">
          <i class="fas fa-headset mr-2 text-purple-500"></i>Hubungi Kami
        </h4>
        <ul class="space-y-4 text-gray-400">
          <li class="flex items-start">
            <i class="fas fa-envelope mt-1 mr-3 text-purple-500"></i>
            <div>
              <div class="text-xs text-gray-500 mb-1">Email</div>
              <a href="mailto:info@nateraproperti.com" class="hover:text-white transition">info@nateraproperti.com</a>
            </div>
          </li>
          <li class="flex items-start">
            <i class="fas fa-phone mt-1 mr-3 text-purple-500"></i>
            <div>
              <div class="text-xs text-gray-500 mb-1">Telepon</div>
              <a href="tel:02112345678" class="hover:text-white transition">(021) 1234-5678</a>
            </div>
          </li>
          <li class="flex items-start">
            <i class="fab fa-whatsapp mt-1 mr-3 text-purple-500"></i>
            <div>
              <div class="text-xs text-gray-500 mb-1">WhatsApp</div>
              <a href="https://wa.me/6281234567890" class="hover:text-white transition">0812-3456-7890</a>
            </div>
          </li>
        </ul>
      </div>
      
      <!-- Newsletter -->
      <div>
        <h4 class="text-lg font-bold mb-6 flex items-center">
          <i class="fas fa-bell mr-2 text-purple-500"></i>Newsletter
        </h4>
        <p class="text-gray-400 mb-4 text-sm">Dapatkan update promo dan cluster terbaru</p>
        <form class="space-y-3">
          <input type="email" placeholder="Email Anda" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl focus:border-purple-500 focus:outline-none transition text-sm">
          <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-3 rounded-xl hover:shadow-lg transition transform hover:scale-105">
            Subscribe
          </button>
        </form>
      </div>
    </div>
    
    <!-- Bottom Footer -->
    <div class="border-t border-gray-800 pt-8">
      <div class="flex flex-col md:flex-row justify-between items-center text-gray-400 text-sm">
        <p>&copy; <?= date('Y') ?> Natera Properti. All Rights Reserved.</p>
        <div class="flex space-x-6 mt-4 md:mt-0">
          <a href="#" class="hover:text-white transition">Privacy Policy</a>
          <a href="#" class="hover:text-white transition">Terms of Service</a>
          <a href="#" class="hover:text-white transition">Sitemap</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script>
  // Smooth scroll animation observer
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);

  document.querySelectorAll('.fade-in-up').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    observer.observe(el);
  });
</script>

</body>
</html>