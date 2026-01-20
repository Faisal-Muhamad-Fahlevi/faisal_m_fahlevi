<?php
// Koneksi Database
$host = 'localhost';
$dbname = 'nateraproperti';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Query untuk mengambil data rumah dengan informasi cluster
$sql = "SELECT r.*, c.nama_cluster, c.lokasi 
        FROM rumah r 
        INNER JOIN cluster c ON r.cluster_id = c.id 
        WHERE r.status = 'tersedia' 
        ORDER BY r.id DESC 
        LIMIT 6";

try {
    $stmt = $pdo->query($sql);
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $properties = [];
    error_log("Error fetching properties: " . $e->getMessage());
}

// Fungsi untuk format harga
function formatRupiah($angka) {
    if ($angka >= 1000000000) {
        return 'Rp' . number_format($angka / 1000000000, 1) . 'M';
    } elseif ($angka >= 1000000) {
        return 'Rp' . number_format($angka / 1000000, 0) . 'jt';
    } else {
        return 'Rp' . number_format($angka, 0, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Natera Properti - Find Your Dream Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body { 
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }
    
    .gradient-text { 
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
      -webkit-background-clip: text; 
      -webkit-text-fill-color: transparent; 
      background-clip: text;
    }
    
    .card-hover { 
      transition: all 0.3s ease; 
    }
    
    .card-hover:hover { 
      transform: translateY(-10px); 
      box-shadow: 0 20px 40px rgba(0,0,0,0.1); 
    }
    
    @media (max-width: 768px) {
      .card-hover:hover {
        transform: translateY(-5px);
      }
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    
    .float-animation {
      animation: float 6s ease-in-out infinite;
    }

    .property-image {
      background-color: #f3f4f6;
      position: relative;
    }

    .property-image img {
      transition: transform 0.3s ease;
    }

    .card-hover:hover .property-image img {
      transform: scale(1.05);
    }

    .no-properties {
      text-align: center;
      padding: 60px 20px;
      background: white;
      border-radius: 16px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="bg-gray-50">
<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-50 via-white to-purple-50 pt-24 sm:pt-28 md:pt-32 pb-12 sm:pb-16 md:pb-20 overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
    <div class="absolute top-10 sm:top-20 left-5 sm:left-10 w-48 sm:w-72 h-48 sm:h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
    <div class="absolute bottom-10 sm:bottom-20 right-5 sm:right-10 w-64 sm:w-96 h-64 sm:h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
  </div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-10 lg:gap-12 items-center">
      <!-- Left Content -->
      <div class="space-y-6 sm:space-y-8 text-center lg:text-left">
        <div class="inline-block">
          <span class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 sm:px-6 py-2 rounded-full text-xs sm:text-sm font-semibold">
            <i class="fas fa-star mr-2"></i>Don't Miss to Appreciate
          </span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
          Let's Find a Home<br>
          <span class="gradient-text">That's Perfect for you</span>
        </h1>
        <p class="text-sm sm:text-base lg:text-lg text-gray-600 max-w-lg mx-auto lg:mx-0">
          Each property design has it's own meaning and we are ready to help you to get a property according to your taste.
        </p>
        
        <!-- Search Box -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6">
          <div class="grid grid-cols-3 gap-2 sm:gap-4 mb-3 sm:mb-4">
            <button class="px-3 sm:px-6 py-2 sm:py-3 bg-blue-600 text-white rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm md:text-base">BUY</button>
            <button class="px-3 sm:px-6 py-2 sm:py-3 bg-gray-100 text-gray-700 rounded-lg sm:rounded-xl font-semibold hover:bg-gray-200 text-xs sm:text-sm md:text-base">SELL</button>
            <button class="px-3 sm:px-6 py-2 sm:py-3 bg-gray-100 text-gray-700 rounded-lg sm:rounded-xl font-semibold hover:bg-gray-200 text-xs sm:text-sm md:text-base">RENT</button>
          </div>
          <form action="properties.php" method="GET">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">
              <div class="flex items-center space-x-2 sm:space-x-3 border border-gray-200 rounded-lg sm:rounded-xl px-3 sm:px-4 py-2 sm:py-3">
                <i class="fas fa-map-marker-alt text-blue-600 text-sm sm:text-base"></i>
                <input type="text" name="location" placeholder="Location" class="w-full outline-none text-gray-700 text-xs sm:text-sm md:text-base">
              </div>
              <div class="flex items-center space-x-2 sm:space-x-3 border border-gray-200 rounded-lg sm:rounded-xl px-3 sm:px-4 py-2 sm:py-3">
                <i class="fas fa-home text-blue-600 text-sm sm:text-base"></i>
                <input type="text" name="type" placeholder="Property Type" class="w-full outline-none text-gray-700 text-xs sm:text-sm md:text-base">
              </div>
              <button type="submit" class="bg-blue-600 text-white rounded-lg sm:rounded-xl font-semibold hover:bg-blue-700 transition py-2 sm:py-3 text-xs sm:text-sm md:text-base">
                <i class="fas fa-search mr-2"></i>Search
              </button>
            </div>
          </form>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4 sm:gap-6 pt-4">
          <div>
            <h3 class="text-2xl sm:text-3xl font-bold text-blue-600">9K+</h3>
            <p class="text-gray-600 text-xs sm:text-sm">Premium Properties</p>
          </div>
          <div>
            <h3 class="text-2xl sm:text-3xl font-bold text-blue-600">5K+</h3>
            <p class="text-gray-600 text-xs sm:text-sm">Happy Customers</p>
          </div>
          <div>
            <h3 class="text-2xl sm:text-3xl font-bold text-blue-600">58+</h3>
            <p class="text-gray-600 text-xs sm:text-sm">Award Winning</p>
          </div>
        </div>
      </div>

      <!-- Hero Image -->
      <div class="relative mt-8 lg:mt-0">
        <div class="relative z-10">
          <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&h=900&fit=crop" 
               class="rounded-2xl sm:rounded-3xl shadow-2xl w-full h-64 sm:h-96 lg:h-[600px] object-cover" alt="Modern House">
          
          <?php if (!empty($properties)): ?>
          <div class="absolute -bottom-4 sm:-bottom-6 -right-4 sm:-right-6 bg-white rounded-xl sm:rounded-2xl shadow-xl p-3 sm:p-4 md:p-6 max-w-[280px] sm:max-w-xs">
            <div class="flex items-start space-x-3 sm:space-x-4">
              <?php 
              $featuredProperty = $properties[0]; 
              $imagePath = !empty($featuredProperty['foto_rumah']) && file_exists('uploads/' . $featuredProperty['foto_rumah']) 
                  ? 'uploads/' . $featuredProperty['foto_rumah'] 
                  : 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=100&h=100&fit=crop';
              ?>
              <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                   class="w-12 h-12 sm:w-16 sm:h-16 rounded-lg sm:rounded-xl object-cover flex-shrink-0" alt="Property">
              <div class="min-w-0">
                <h4 class="font-bold text-gray-900 text-xs sm:text-sm md:text-base truncate">
                  <?php echo htmlspecialchars($featuredProperty['nama_rumah']); ?>
                </h4>
                <p class="text-xs text-gray-600 mb-2 line-clamp-1">
                  <?php echo htmlspecialchars($featuredProperty['nama_cluster']); ?>
                </p>
                <div class="flex items-center space-x-2 sm:space-x-4 text-xs text-gray-500 mb-2 sm:mb-3">
                  <span><i class="fas fa-bed mr-1"></i><?php echo $featuredProperty['kamar_tidur']; ?></span>
                  <span><i class="fas fa-bath mr-1"></i><?php echo $featuredProperty['kamar_mandi']; ?></span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-base sm:text-xl md:text-2xl font-bold text-blue-600">
                    <?php echo formatRupiah($featuredProperty['harga']); ?>
                  </span>
                  <a href="detail-rumah.php?id=<?php echo $featuredProperty['id']; ?>" 
                     class="bg-blue-600 text-white px-2 sm:px-4 py-1 sm:py-2 rounded-lg text-xs sm:text-sm font-semibold hover:bg-blue-700">
                    See more
                  </a>
                </div>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- What We Do -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10 sm:mb-12 lg:mb-16">
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-3 sm:mb-4">What we do?</h2>
      <p class="text-sm sm:text-base text-gray-600 max-w-2xl mx-auto px-4">Each property design has it's own meaning and we are ready to help you to get a property according to your taste.</p>
    </div>
    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
      <div class="text-center group">
        <div class="bg-blue-100 w-16 h-16 sm:w-20 sm:h-20 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6 group-hover:bg-blue-600 transition">
          <i class="fas fa-comments text-2xl sm:text-3xl text-blue-600 group-hover:text-white transition"></i>
        </div>
        <h3 class="text-sm sm:text-base lg:text-xl font-bold mb-2 sm:mb-3">Communication</h3>
        <p class="text-xs sm:text-sm text-gray-600 px-2">Each property design has it's own meaning</p>
      </div>
      
      <div class="text-center group">
        <div class="bg-purple-100 w-16 h-16 sm:w-20 sm:h-20 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6 group-hover:bg-purple-600 transition">
          <i class="fas fa-shield-alt text-2xl sm:text-3xl text-purple-600 group-hover:text-white transition"></i>
        </div>
        <h3 class="text-sm sm:text-base lg:text-xl font-bold mb-2 sm:mb-3">Reliability</h3>
        <p class="text-xs sm:text-sm text-gray-600 px-2">Each property design has it's own meaning</p>
      </div>
      
      <div class="text-center group">
        <div class="bg-green-100 w-16 h-16 sm:w-20 sm:h-20 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6 group-hover:bg-green-600 transition">
          <i class="fas fa-award text-2xl sm:text-3xl text-green-600 group-hover:text-white transition"></i>
        </div>
        <h3 class="text-sm sm:text-base lg:text-xl font-bold mb-2 sm:mb-3">Quality First</h3>
        <p class="text-xs sm:text-sm text-gray-600 px-2">Each property design has it's own meaning</p>
      </div>
      
      <div class="text-center group">
        <div class="bg-orange-100 w-16 h-16 sm:w-20 sm:h-20 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6 group-hover:bg-orange-600 transition">
          <i class="fas fa-users text-2xl sm:text-3xl text-orange-600 group-hover:text-white transition"></i>
        </div>
        <h3 class="text-sm sm:text-base lg:text-xl font-bold mb-2 sm:mb-3">Families</h3>
        <p class="text-xs sm:text-sm text-gray-600 px-2">Each property design has it's own meaning</p>
      </div>
    </div>
  </div>
</section>

<!-- Best Properties Available -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10 sm:mb-12 lg:mb-16">
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-3 sm:mb-4">Best Properties Available</h2>
      <p class="text-sm sm:text-base text-gray-600 max-w-2xl mx-auto px-4">Each property design has it own meaning and we are ready to help you to get a property according to your taste.</p>
    </div>
    
    <?php if (empty($properties)): ?>
      <div class="no-properties">
        <i class="fas fa-home text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Properti</h3>
        <p class="text-gray-500">Properti akan segera ditampilkan di sini.</p>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        <?php foreach ($properties as $property): 
          $imagePath = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&h=600&fit=crop';
          if (!empty($property['foto_rumah']) && file_exists('uploads/' . $property['foto_rumah'])) {
              $imagePath = 'uploads/' . htmlspecialchars($property['foto_rumah']);
          }
        ?>
        <div class="bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg card-hover">
          <div class="relative h-48 sm:h-56 md:h-64 property-image overflow-hidden">
            <img src="<?php echo $imagePath; ?>" 
                 class="w-full h-full object-cover" 
                 alt="<?php echo htmlspecialchars($property['nama_rumah']); ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&h=600&fit=crop'">
            <div class="absolute top-3 sm:top-4 left-3 sm:left-4 bg-white px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
              <i class="fas fa-star text-yellow-400 mr-1"></i>Popular
            </div>
            <?php if ($property['status'] == 'terjual'): ?>
            <div class="absolute top-3 sm:top-4 right-3 sm:right-4 bg-red-600 text-white px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
              TERJUAL
            </div>
            <?php endif; ?>
          </div>
          <div class="p-4 sm:p-6">
            <h3 class="text-base sm:text-lg lg:text-xl font-bold text-gray-900 mb-2">
              <?php echo htmlspecialchars($property['nama_rumah']); ?>
            </h3>
            <p class="text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4">
              <?php echo htmlspecialchars($property['nama_cluster']); ?>
            </p>
            
            <div class="flex items-center space-x-3 sm:space-x-4 text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4">
              <span><i class="fas fa-bed mr-1"></i><?php echo $property['kamar_tidur']; ?> Bedroom</span>
              <span><i class="fas fa-bath mr-1"></i><?php echo $property['kamar_mandi']; ?> Bathroom</span>
            </div>
            
            <div class="flex items-center space-x-2 sm:space-x-3 text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4">
              <span><i class="fas fa-ruler-combined mr-1"></i><?php echo number_format($property['luas_bangunan'], 0); ?>m²</span>
              <span><i class="fas fa-map mr-1"></i><?php echo number_format($property['luas_tanah'], 0); ?>m²</span>
            </div>
            
            <div class="flex items-center justify-between pt-3 sm:pt-4 border-t">
              <span class="text-lg sm:text-xl lg:text-2xl font-bold text-blue-600">
                <?php echo formatRupiah($property['harga']); ?>
              </span>
              <a href="detail-rumah.php?id=<?php echo $property['id']; ?>" 
                 class="bg-blue-600 text-white px-4 sm:px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition text-xs sm:text-sm">
                See more
              </a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="text-center mt-10 sm:mt-12">
        <a href="properties.php" class="inline-block bg-blue-600 text-white px-8 sm:px-10 py-3 sm:py-4 rounded-xl font-semibold hover:bg-blue-700 transition text-sm sm:text-base">
          View All Properties <i class="fas fa-arrow-right ml-2"></i>
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- CTA Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-10 lg:gap-12 items-center">
      <div class="space-y-4 sm:space-y-6 text-center lg:text-left">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 leading-tight">
          We are ready to make your Dream come true
        </h2>
        <p class="text-sm sm:text-base lg:text-lg text-gray-600">
          Each property design has it's own meaning and we are ready to help you to get a property according to your needs.
        </p>
        <a href="contact.php" class="inline-block bg-blue-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-semibold hover:bg-blue-700 transition text-sm sm:text-base">
          Get more <i class="fas fa-arrow-right ml-2"></i>
        </a>
      </div>
      
      <div class="grid grid-cols-2 gap-3 sm:gap-4">
        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=500&fit=crop" 
             class="rounded-xl sm:rounded-2xl shadow-lg w-full h-60 sm:h-80 object-cover" alt="Property 1">
        <div class="space-y-3 sm:space-y-4">
          <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&h=240&fit=crop" 
               class="rounded-xl sm:rounded-2xl shadow-lg w-full h-28 sm:h-48 object-cover" alt="Property 2">
          <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=400&h=240&fit=crop" 
               class="rounded-xl sm:rounded-2xl shadow-lg w-full h-28 object-cover" alt="Property 3">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter -->
<section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-blue-600 to-purple-600">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-10 lg:gap-12 items-center">
      <div class="text-white text-center lg:text-left">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-3 sm:mb-4">Subscribe To Our Newsletter</h2>
        <p class="text-sm sm:text-base lg:text-lg text-blue-100">Get our latest properties, deals and offers.</p>
      </div>
      <form action="subscribe.php" method="POST" class="bg-white rounded-xl sm:rounded-2xl p-2 flex flex-col sm:flex-row gap-2">
        <input type="email" name="email" placeholder="Enter Your Email" required
               class="flex-1 px-4 sm:px-6 py-3 sm:py-4 outline-none rounded-lg sm:rounded-xl text-gray-700 text-sm sm:text-base">
        <button type="submit" class="bg-blue-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-lg sm:rounded-xl font-semibold hover:bg-blue-700 transition text-sm sm:text-base">
          SUBSCRIBE
        </button>
      </form>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-8 sm:py-10 lg:py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 mb-6 sm:mb-8">
      <div>
        <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4">Natera Properti</h3>
        <p class="text-sm sm:text-base text-gray-400">Find your dream home with us</p>
      </div>
      <div>
        <h4 class="font-semibold mb-3 sm:mb-4 text-sm sm:text-base">Quick Links</h4>
        <ul class="space-y-2 text-sm sm:text-base">
          <li><a href="index.php" class="text-gray-400 hover:text-white transition">Home</a></li>
          <li><a href="properties.php" class="text-gray-400 hover:text-white transition">Properties</a></li>
          <li><a href="gallery.php" class="text-gray-400 hover:text-white transition">Gallery</a></li>
          <li><a href="contact.php" class="text-gray-400 hover:text-white transition">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-3 sm:mb-4 text-sm sm:text-base">Contact</h4>
        <ul class="space-y-2 text-xs sm:text-sm text-gray-400">
          <li><i class="fas fa-envelope mr-2"></i>info@nateraproperti.com</li>
          <li><i class="fas fa-phone mr-2"></i>(021) 1234-5678</li>
          <li><i class="fab fa-whatsapp mr-2"></i>0812-3456-7890</li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-3 sm:mb-4 text-sm sm:text-base">Follow Us</h4>
        <div class="flex space-x-3 sm:space-x-4">
          <a href="#" class="bg-gray-800 w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center hover:bg-blue-600 transition">
            <i class="fab fa-facebook-f text-sm"></i>
          </a>
          <a href="#" class="bg-gray-800 w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
            <i class="fab fa-instagram text-sm"></i>
          </a>
          <a href="#" class="bg-gray-800 w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center hover:bg-blue-400 transition">
            <i class="fab fa-twitter text-sm"></i>
          </a>
        </div>
      </div>
    </div>
    <div class="border-t border-gray-800 pt-6 sm:pt-8 text-center text-gray-400 text-xs sm:text-sm">
      <p>&copy; 2026 Natera Properti. All Rights Reserved.</p>
    </div>
  </div>
</footer>

</body>
</html>