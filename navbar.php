<nav class="bg-white shadow-lg fixed w-full z-50 top-0">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-20">
      <!-- Logo -->
      <div class="flex items-center">
        <a href="index.php" class="text-3xl font-bold text-blue-600">
          Natera <span class="text-gray-800">Properti</span>
        </a>
      </div>

      <!-- Desktop Menu -->
      <div class="hidden md:flex items-center space-x-8">
        <a href="index.php" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200">Beranda</a>
        <a href="tentang.php" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200">Tentang</a>
        <a href="cluster.php" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200">Cluster</a>
        <a href="galeri.php" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200">Galeri</a>
        <a href="kontak.php" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition duration-200">Kontak</a>
      </div>

      <!-- Mobile Menu Button -->
      <div class="md:hidden flex items-center">
        <button onclick="toggleMenu()" class="text-gray-700 hover:text-blue-600 focus:outline-none">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
    <div class="px-4 pt-2 pb-4 space-y-2">
      <a href="index.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">Beranda</a>
      <a href="tentang.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">Tentang</a>
      <a href="cluster.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">Cluster</a>
      <a href="galeri.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">Galeri</a>
      <a href="kontak.php" class="block px-4 py-3 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 transition">Kontak</a>
    </div>
  </div>
</nav>

<script>
function toggleMenu() {
  const menu = document.getElementById('mobileMenu');
  menu.classList.toggle('hidden');
}
</script>