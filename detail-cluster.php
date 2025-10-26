<?php 
include 'config/db.php';
$id = $_GET['id'];
$cluster = $conn->query("SELECT * FROM cluster WHERE id=$id")->fetch_assoc();
$rumah = $conn->query("SELECT * FROM rumah WHERE cluster_id=$id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $cluster['nama_cluster'] ?> - Detail Cluster</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<?php include 'navbar.php'; ?>

<!-- Cluster Detail -->
<div class="pt-32 pb-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Image -->
    <div class="mb-12">
      <div class="relative h-96 rounded-3xl overflow-hidden shadow-2xl">
        <img src="uploads/cluster/<?= $cluster['foto_utama'] ?>" class="w-full h-full object-cover" alt="<?= $cluster['nama_cluster'] ?>">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
        <div class="absolute bottom-8 left-8">
          <h1 class="text-5xl font-bold text-white mb-2"><?= $cluster['nama_cluster'] ?></h1>
        </div>
      </div>
    </div>

    <!-- Description -->
    <div class="bg-white rounded-2xl p-8 shadow-lg mb-12">
      <h2 class="text-3xl font-bold mb-4 text-gray-900">Tentang Cluster</h2>
      <p class="text-gray-600 text-lg leading-relaxed"><?= $cluster['deskripsi'] ?></p>
    </div>

    <!-- Rumah List -->
    <div class="mb-8">
      <h2 class="text-3xl font-bold mb-8 text-gray-900">Daftar Unit Rumah</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while($r = $rumah->fetch_assoc()): ?>
          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
            <div class="relative h-56 overflow-hidden">
              <img src="uploads/rumah/<?= $r['foto_rumah'] ?>" class="w-full h-full object-cover hover:scale-110 transition duration-500" alt="<?= $r['nama_rumah'] ?>">
              <div class="absolute top-4 right-4 bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-semibold">Tipe <?= $r['tipe'] ?></div>
            </div>
            <div class="p-6">
              <h3 class="text-2xl font-bold mb-3 text-gray-900"><?= $r['nama_rumah'] ?></h3>
              <div class="flex items-center justify-between mb-4 text-gray-600">
                <div class="flex items-center">
                  <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                  <span><?= $r['kamar_tidur'] ?> KT</span>
                </div>
                <div class="flex items-center">
                  <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                  <span><?= $r['kamar_mandi'] ?> KM</span>
                </div>
              </div>
              <div class="text-3xl font-bold text-blue-600 mb-4">Rp<?= number_format($r['harga'],0,',','.') ?></div>
              <a href="detail-rumah.php?id=<?= $r['id'] ?>" class="block text-center bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition">Lihat Detail</a>
            </div>
          </div>
        <?php endwhile; ?>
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
        <p class="text-gray-400">Wujudkan hunian impian Anda bersama kami</p>
      </div>
      <div>
        <h4 class="font-semibold mb-4">Menu</h4>
        <ul class="space-y-2">
          <li><a href="index.php" class="text-gray-400 hover:text-white transition">Beranda</a></li>
          <li><a href="tentang.php" class="text-gray-400 hover:text-white transition">Tentang</a></li>
          <li><a href="cluster.php" class="text-gray-400 hover:text-white transition">Cluster</a></li>
          <li><a href="galeri.php" class="text-gray-400 hover:text-white transition">Galeri</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-4">Kontak</h4>
        <ul class="space-y-2 text-gray-400">
          <li>Email: info@nateraproperti.com</li>
          <li>Telp: (021) 1234-5678</li>
          <li>WhatsApp: 0812-3456-7890</li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-4">Ikuti Kami</h4>
        <div class="flex space-x-4">
          <a href="#" class="bg-gray-800 p-3 rounded-full hover:bg-gray-700 transition">FB</a>
          <a href="#" class="bg-gray-800 p-3 rounded-full hover:bg-gray-700 transition">IG</a>
          <a href="#" class="bg-gray-800 p-3 rounded-full hover:bg-gray-700 transition">TW</a>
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