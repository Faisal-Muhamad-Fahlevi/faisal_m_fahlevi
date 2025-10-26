<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Natera Properti</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Poppins', sans-serif; }
    .map-container {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
  </style>
</head>
<body class="bg-gray-50">

<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-600 to-purple-600 pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <div class="absolute top-20 left-10 w-96 h-96 bg-white/10 rounded-full filter blur-3xl"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-white/10 rounded-full filter blur-3xl"></div>
  </div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">Get In Touch</h1>
    <p class="text-xl text-blue-100 max-w-2xl mx-auto">
      We're here to help you find your perfect home. Contact us today and let's make your dream a reality
    </p>
  </div>
</section>

<!-- Contact Section -->
<section class="py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
      <!-- Contact Form -->
      <div>
        <div class="mb-8">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Send us a Message</h2>
          <p class="text-gray-600">Fill out the form below and we'll get back to you as soon as possible</p>
        </div>

        <form action="simpan-pesan.php" method="POST" class="space-y-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              <i class="fas fa-user text-blue-600 mr-2"></i>Full Name
            </label>
            <input type="text" name="nama" 
                   class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" 
                   placeholder="Enter your full name" required>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              <i class="fas fa-envelope text-blue-600 mr-2"></i>Email Address
            </label>
            <input type="email" name="email" 
                   class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" 
                   placeholder="your.email@example.com" required>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              <i class="fas fa-comment-dots text-blue-600 mr-2"></i>Your Message
            </label>
            <textarea name="pesan" rows="6" 
                      class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition resize-none" 
                      placeholder="Tell us what you're looking for..." required></textarea>
          </div>

          <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-xl font-bold hover:shadow-lg transform hover:-translate-y-1 transition">
            <i class="fas fa-paper-plane mr-2"></i>Send Message
          </button>
        </form>
      </div>

      <!-- Contact Info -->
      <div class="space-y-6">
        <!-- Contact Cards -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
          <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
          
          <div class="space-y-6">
            <div class="flex items-start space-x-4">
              <div class="bg-blue-100 w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-map-marker-alt text-2xl text-blue-600"></i>
              </div>
              <div>
                <h4 class="font-bold text-gray-900 mb-1">Office Address</h4>
                <p class="text-gray-600">Jl. Properti Indah No. 123<br>Jakarta Selatan, DKI Jakarta 12345</p>
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="bg-green-100 w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-phone text-2xl text-green-600"></i>
              </div>
              <div>
                <h4 class="font-bold text-gray-900 mb-1">Phone Number</h4>
                <p class="text-gray-600">(021) 1234-5678<br>0812-3456-7890</p>
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="bg-purple-100 w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-envelope text-2xl text-purple-600"></i>
              </div>
              <div>
                <h4 class="font-bold text-gray-900 mb-1">Email Address</h4>
                <p class="text-gray-600">info@nateraproperti.com<br>sales@nateraproperti.com</p>
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="bg-orange-100 w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-clock text-2xl text-orange-600"></i>
              </div>
              <div>
                <h4 class="font-bold text-gray-900 mb-1">Working Hours</h4>
                <p class="text-gray-600">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 4:00 PM</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Social Media -->
        <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl shadow-lg p-8 text-white">
          <h3 class="text-2xl font-bold mb-4">Follow Us</h3>
          <p class="text-blue-100 mb-6">Stay connected with us on social media for the latest updates and property listings</p>
          
          <div class="grid grid-cols-2 gap-4">
            <a href="#" class="bg-white/20 backdrop-blur rounded-xl p-4 hover:bg-white/30 transition text-center">
              <i class="fab fa-facebook-f text-3xl mb-2"></i>
              <p class="font-semibold">Facebook</p>
            </a>
            <a href="#" class="bg-white/20 backdrop-blur rounded-xl p-4 hover:bg-white/30 transition text-center">
              <i class="fab fa-instagram text-3xl mb-2"></i>
              <p class="font-semibold">Instagram</p>
            </a>
            <a href="#" class="bg-white/20 backdrop-blur rounded-xl p-4 hover:bg-white/30 transition text-center">
              <i class="fab fa-whatsapp text-3xl mb-2"></i>
              <p class="font-semibold">WhatsApp</p>
            </a>
            <a href="#" class="bg-white/20 backdrop-blur rounded-xl p-4 hover:bg-white/30 transition text-center">
              <i class="fab fa-youtube text-3xl mb-2"></i>
              <p class="font-semibold">YouTube</p>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Map Section -->
<section class="py-20 bg-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Find Us on Map</h2>
      <p class="text-gray-600">Visit our office or schedule a property viewing today</p>
    </div>
    
    <div class="map-container rounded-2xl shadow-2xl overflow-hidden h-96">
      <!-- Replace with actual Google Maps embed or use map API -->
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613!3d-6.1751171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sJakarta!5e0!3m2!1sen!2sid!4v1234567890"
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
      </iframe>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
      <p class="text-gray-600">Find answers to common questions about our properties and services</p>
    </div>

    <div class="space-y-4">
      <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
        <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(1)">
          <h3 class="font-bold text-gray-900 text-lg">How can I schedule a property viewing?</h3>
          <i class="fas fa-chevron-down text-blue-600 transition-transform" id="icon-1"></i>
        </button>
        <div class="hidden mt-4 text-gray-600" id="faq-1">
          <p>You can schedule a property viewing by contacting us via phone, WhatsApp, or by filling out the contact form above. Our team will get back to you within 24 hours to arrange a convenient time.</p>
        </div>
      </div>

      <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
        <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(2)">
          <h3 class="font-bold text-gray-900 text-lg">What payment methods do you accept?</h3>
          <i class="fas fa-chevron-down text-blue-600 transition-transform" id="icon-2"></i>
        </button>
        <div class="hidden mt-4 text-gray-600" id="faq-2">
          <p>We offer flexible payment options including cash, bank transfer, and installment plans through KPR (Home Ownership Credit). We also work with major banks to provide the best financing solutions for you.</p>
        </div>
      </div>

      <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
        <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(3)">
          <h3 class="font-bold text-gray-900 text-lg">Are there any ongoing promotions?</h3>
          <i class="fas fa-chevron-down text-blue-600 transition-transform" id="icon-3"></i>
        </button>
        <div class="hidden mt-4 text-gray-600" id="faq-3">
          <p>Yes! We regularly offer special promotions including discounts, free upgrades, and waived fees. Contact us directly to learn about our current offers and find the best deal for your dream home.</p>
        </div>
      </div>

      <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
        <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(4)">
          <h3 class="font-bold text-gray-900 text-lg">What facilities are included in the cluster?</h3>
          <i class="fas fa-chevron-down text-blue-600 transition-transform" id="icon-4"></i>
        </button>
        <div class="hidden mt-4 text-gray-600" id="faq-4">
          <p>Our clusters feature 24/7 security, swimming pools, parks, children's playgrounds, sports facilities, and more. Each cluster has its own unique amenities - contact us for specific details about your preferred property.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-blue-600 to-purple-600">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-4xl font-bold text-white mb-6">Ready to Find Your Dream Home?</h2>
    <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
      Our team is ready to help you every step of the way
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="https://wa.me/6281234567890" target="_blank" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition inline-flex items-center justify-center">
        <i class="fab fa-whatsapp text-2xl mr-2"></i>Chat on WhatsApp
      </a>
      <a href="tel:02112345678" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-bold hover:bg-white hover:text-blue-600 transition inline-flex items-center justify-center">
        <i class="fas fa-phone mr-2"></i>Call Us Now
      </a>
    </div>
  </div>
</section>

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
          <li><a href="kontak.php" class="text-gray-400 hover:text-white transition">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-4">Contact</h4>
        <ul class="space-y-2 text-gray-400">
          <li><i class="fas fa-envelope mr-2"></i>info@nateraproperti.com</li>
          <li><i class="fas fa-phone mr-2"></i>(021) 1234-5678</li>
          <li><i class="fab fa-whatsapp mr-2"></i>0812-3456-7890</li>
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
          <a href="#" class="bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-400 transition">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center hover:bg-red-600 transition">
            <i class="fab fa-youtube"></i>
          </a>
        </div>
      </div>
    </div>
    <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
      <p>&copy; <?= date('Y') ?> Natera Properti. All Rights Reserved.</p>
    </div>
  </div>
</footer>

<script>
function toggleFAQ(id) {
  const faq = document.getElementById(`faq-${id}`);
  const icon = document.getElementById(`icon-${id}`);
  
  if (faq.classList.contains('hidden')) {
    faq.classList.remove('hidden');
    icon.style.transform = 'rotate(180deg)';
  } else {
    faq.classList.add('hidden');
    icon.style.transform = 'rotate(0deg)';
  }
}
</script>

</body>
</html>