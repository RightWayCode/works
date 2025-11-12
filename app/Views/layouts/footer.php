<footer class="px-4 pt-10 pb-6 text-white bg-gray-900 md:px-8">
  <div class="grid grid-cols-1 gap-8 mx-auto max-w-7xl sm:grid-cols-2 md:grid-cols-4">

    <!-- Logo & Description -->
    <div>
      <a href="<?= base_url('/') ?>" class="text-2xl font-bold text-white">
        🧥 Clothify
      </a>
      <p class="mt-2 text-sm text-gray-400">
        Elevate your style with our curated fashion collections. Trendy, sustainable, and affordable.
      </p>
      <div class="flex mt-4 space-x-4">
        <a href="#" class="hover:text-blue-400"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="hover:text-pink-400"><i class="fab fa-instagram"></i></a>
        <a href="#" class="hover:text-blue-300"><i class="fab fa-twitter"></i></a>
        <a href="#" class="hover:text-blue-600"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>

    <!-- Shop Links -->
    <div>
      <h4 class="mb-3 text-lg font-semibold">Shop</h4>
      <ul class="space-y-2 text-sm text-gray-400">
        <li><a href="<?= base_url('shop') ?>" class="hover:text-white">All Products</a></li>
        <li><a href="<?= base_url('categories') ?>" class="hover:text-white">Categories</a></li>
        <li><a href="<?= base_url('favorites') ?>" class="hover:text-white">Favorites</a></li>
        <li><a href="<?= base_url('cart') ?>" class="hover:text-white">Cart</a></li>
      </ul>
    </div>

    <!-- Support Links -->
    <div>
      <h4 class="mb-3 text-lg font-semibold">Support</h4>
      <ul class="space-y-2 text-sm text-gray-400">
        <li><a href="<?= base_url('about') ?>" class="hover:text-white">About Us</a></li>
        <li><a href="<?= base_url('faqs') ?>" class="hover:text-white">FAQs</a></li>
        <li><a href="<?= base_url('policy') ?>" class="hover:text-white">Privacy Policy</a></li>
      </ul>
    </div>

    <!-- Newsletter -->
    <div>
      <h4 class="mb-3 text-lg font-semibold">Newsletter</h4>
      <p class="mb-2 text-sm text-gray-400">
        Get exclusive offers & news in your inbox.
      </p>
      <form action="<?= base_url('subscribe') ?>" method="post" class="flex items-center space-x-2">
        <input 
          type="email" 
          name="email" 
          placeholder="Your email"
          required
          class="w-full px-3 py-2 text-sm text-white placeholder-gray-400 bg-gray-800 rounded focus:outline-none"
        >
        <button 
          type="submit" 
          class="px-3 py-2 text-sm font-semibold text-gray-900 bg-white rounded hover:bg-gray-200"
        >
          Subscribe
        </button>
      </form>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="pt-4 mt-10 text-sm text-center text-gray-500 border-t border-gray-700">
    &copy; <?= date('Y') ?> Clothify. All rights reserved.
  </div>
</footer>
