<?php 
include 'config/db.php';
$id = $_GET['id'];
$rumah = $conn->query("SELECT r.*, c.nama_cluster, c.lokasi, c.deskripsi as deskripsi_cluster 
                       FROM rumah r 
                       LEFT JOIN cluster c ON r.cluster_id = c.id 
                       WHERE r.id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $rumah['nama_rumah'] ?> - Natera Properti</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Poppins', sans-serif; }
  </style>
</head>
<body class="bg-gray-50">

<?php include 'navbar.php'; ?>

<div class="pt-32 pb-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <div class="flex items-center space-x-2 text-sm text-gray-600 mb-8">
      <a href="index.php" class="hover:text-blue-600">Home</a>
      <i class="fas fa-chevron-right text-xs"></i>
      <a href="cluster.php" class="hover:text-blue-600">Properties</a>
      <i class="fas fa-chevron-right text-xs"></i>
      <span class="text-gray-900 font-semibold"><?= $rumah['nama_rumah'] ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Main Content -->
      <div class="lg:col-span-2 space-y-8">
        <!-- Image Gallery -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
          <div class="relative h-96">
            <img src="uploads/rumah/<?= $rumah['foto_rumah'] ?>" 
                 class="w-full h-full object-cover" 
                 alt="<?= $rumah['nama_rumah'] ?>">
            <div class="absolute top-6 left-6 bg-green-500 text-white px-4 py-2 rounded-full font-semibold">
              <i class="fas fa-check-circle mr-2"></i><?= ucfirst($rumah['status']) ?>
            </div>
          </div>
        </div>

        <!-- Property Info -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
          <div class="flex items-start justify-between mb-6">
            <div>
              <h1 class="text-3xl font-bold text-gray-900 mb-2"><?= $rumah['nama_rumah'] ?></h1>
              <div class="flex items-center text-gray-600 mb-4">
                <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
                <span><?= $rumah['lokasi'] ?? 'Jakarta, Indonesia' ?></span>
              </div>
              <div class="flex items-center space-x-2">
                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">
                  <?= $rumah['tipe'] ?? 'Residential' ?>
                </span>
                <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm font-semibold">
                  <?= $rumah['nama_cluster'] ?>
                </span>
              </div>
            </div>
            <div class="text-right">
              <p class="text-sm text-gray-500 mb-1">Starting Price</p>
              <p class="text-3xl font-bold text-blue-600">
                Rp<?= number_format($rumah['harga'], 0, ',', '.') ?>
              </p>
            </div>
          </div>

          <!-- Features Grid -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
            <div class="text-center p-4 bg-gray-50 rounded-xl">
              <i class="fas fa-bed text-3xl text-blue-600 mb-2"></i>
              <p class="text-2xl font-bold text-gray-900"><?= $rumah['kamar_tidur'] ?></p>
              <p class="text-sm text-gray-600">Bedrooms</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded-xl">
              <i class="fas fa-bath text-3xl text-purple-600 mb-2"></i>
              <p class="text-2xl font-bold text-gray-900"><?= $rumah['kamar_mandi'] ?></p>
              <p class="text-sm text-gray-600">Bathrooms</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded-xl">
              <i class="fas fa-ruler-combined text-3xl text-green-600 mb-2"></i>
              <p class="text-2xl font-bold text-gray-900"><?= $rumah['luas_bangunan'] ?></p>
              <p class="text-sm text-gray-600">m² Building</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded-xl">
              <i class="fas fa-map text-3xl text-orange-600 mb-2"></i>
              <p class="text-2xl font-bold text-gray-900"><?= $rumah['luas_tanah'] ?></p>
              <p class="text-sm text-gray-600">m² Land</p>
            </div>
          </div>

          <!-- Description -->
          <div class="border-t pt-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Property Description</h2>
            <p class="text-gray-600 leading-relaxed">
              <?= $rumah['deskripsi_cluster'] ?? 'Properti modern dengan desain kontemporer yang menawan. Terletak di lokasi strategis dengan akses mudah ke berbagai fasilitas. Dilengkapi dengan material berkualitas tinggi dan finishing premium. Cocok untuk keluarga modern yang menginginkan kenyamanan dan gaya hidup berkelas.' ?>
            </p>
          </div>

          <!-- Amenities -->
          <div class="border-t pt-6 mt-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Amenities & Features</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
              <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="text-gray-700">Security 24/7</span>
              </div>
              <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="text-gray-700">Swimming Pool</span>
              </div>
              <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="text-gray-700">Garden</span>
              </div>
              <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="text-gray-700">Parking Area</span>
              </div>
              <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="text-gray-700">Modern Kitchen</span>
              </div>
              <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="text-gray-700">Balcony</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <!-- Contact Card -->
        <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl shadow-lg p-8 text-white">
          <h3 class="text-2xl font-bold mb-4">Interested in this property?</h3>
          <p class="text-blue-100 mb-6">Contact us now for more information</p>
          
          <form action="simpan-minat.php" method="POST" class="space-y-4">
            <input type="hidden" name="rumah_id" value="<?= $rumah['id'] ?>">
            
            <div>
              <input type="text" name="nama" placeholder="Full Name" 
                     class="w-full px-4 py-3 rounded-xl bg-white/20 backdrop-blur border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50" required>
            </div>
            
            <div>
              <input type="tel" name="telepon" placeholder="WhatsApp Number" 
                     class="w-full px-4 py-3 rounded-xl bg-white/20 backdrop-blur border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50" required>
            </div>
            
            <div>
              <input type="email" name="email" placeholder="Email Address" 
                     class="w-full px-4 py-3 rounded-xl bg-white/20 backdrop-blur border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50">
            </div>
            
            <div>
              <textarea name="catatan" rows="3" placeholder="Additional Notes..." 
                        class="w-full px-4 py-3 rounded-xl bg-white/20 backdrop-blur border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50"></textarea>
            </div>
            
            <button type="submit" class="w-full bg-white text-blue-600 py-4 rounded-xl font-bold hover:bg-gray-100 transition">
              <i class="fas fa-paper-plane mr-2"></i>Submit Interest
            </button>
          </form>
        </div>

        <!-- Agent Card -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
          <div class="flex items-center space-x-4 mb-6">
            <img src="https://ui-avatars.com/api/?name=Property+Agent&background=3B82F6&color=fff&size=80" 
                 class="w-16 h-16 rounded-full" alt="Agent">
            <div>
              <h4 class="font-bold text-gray-900">Property Agent</h4>
              <p class="text-sm text-gray-600">Sales Manager</p>
              <div class="flex items-center mt-1">
                <i class="fas fa-star text-yellow-400 text-xs"></i>
                <i class="fas fa-star text-yellow-400 text-xs"></i>
                <i class="fas fa-star text-yellow-400 text-xs"></i>
                <i class="fas fa-star text-yellow-400 text-xs"></i>
                <i class="fas fa-star text-yellow-400 text-xs"></i>
                <span class="text-xs text-gray-600 ml-2">(5.0)</span>
              </div>
            </div>
          </div>
          
          <div class="space-y-3">
            <a href="tel:02112345678" class="flex items-center justify-center space-x-2 w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition">
              <i class="fas fa-phone"></i>
              <span>Call Now</span>
            </a>
            <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center justify-center space-x-2 w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition">
              <i class="fab fa-whatsapp"></i>
              <span>WhatsApp</span>
            </a>
          </div>
        </div>

        <!-- Similar Properties -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
          <h3 class="text-xl font-bold text-gray-900 mb-4">Similar Properties</h3>
          <div class="space-y-4">
            <?php
            $similar = $conn->query("SELECT * FROM rumah WHERE cluster_id = {$rumah['cluster_id']} AND id != $id LIMIT 3");
            while ($s = $similar->fetch_assoc()):
            ?>
            <a href="detail-rumah.php?id=<?= $s['id'] ?>" class="block group">
              <div class="flex space-x-3">
                <img src="uploads/rumah/<?= $s['foto_rumah'] ?>" 
                     class="w-20 h-20 rounded-lg object-cover" alt="<?= $s['nama_rumah'] ?>">
                <div class="flex-1">
                  <h4 class="font-semibold text-gray-900 group-hover:text-blue-600 transition text-sm mb-1">
                    <?= $s['nama_rumah'] ?>
                  </h4>
                  <p class="text-xs text-gray-600 mb-2">
                    <i class="fas fa-bed mr-1"></i><?= $s['kamar_tidur'] ?> Bed
                    <i class="fas fa-bath ml-2 mr-1"></i><?= $s['kamar_mandi'] ?> Bath
                  </p>
                  <p class="text-blue-600 font-bold text-sm">
                    Rp<?= number_format($s['harga'], 0, ',', '.') ?>
                  </p>
                </div>
              </div>
            </a>
            <?php endwhile; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
      <div>
        <h3 class="text-2xl font-bold mb-4">Natera Properti</h3>
        <p class="text-gray-400">Find your dream home with us</p>
      </div>
      <div>
        <h4 class="font-semibold mb-4">Quick Links</h4>
        <ul class="space-y-2">
          <li><a href="index.php" class="text-gray-400 hover:text-white transition">Home</a></li>
          <li><a href="cluster.php" class="text-gray-400 hover:text-white transition">Properties</a></li>
          <li><a href="galeri.php" class="text-gray-400 hover:text-white transition">Gallery</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-4">Contact</h4>
        <ul class="space-y-2 text-gray-400">
          <li><i class="fas fa-envelope mr-2"></i>info@nateraproperti.com</li>
          <li><i class="fas fa-phone mr-2"></i>(021) 1234-5678</li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-4">Follow Us</h4>
        <div class="flex space-x-4">
          <a href="#" class="bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-600 transition">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
            <i class="fab fa-instagram"></i>
          </a>
        </div>
      </div>
    </div>
    <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
      <p>&copy; <?= date('Y') ?> Natera Properti. All Rights Reserved.</p>
    </div>
  </div>
</footer>

</body>
</html>