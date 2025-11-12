<?php
$auth = session()->get('user'); // example session-based auth check
?>
<header class="sticky top-0 z-50 bg-white shadow-md">
  <div class="container flex items-center justify-between gap-4 p-4 mx-auto">

    <!-- Logo -->
    <a href="<?= base_url('/') ?>" class="flex items-center gap-2 text-2xl font-bold text-gray-800">
      🧥 <span class="hidden md:inline">Clothify</span>
    </a>

    <!-- Search Bar -->
    <form action="<?= base_url('search') ?>" method="get" class="flex-1 hidden md:flex items-center max-w-md">
      <input 
        type="text" 
        name="q" 
        placeholder="Search products..." 
        class="w-full px-4 py-2 text-sm text-gray-700 border rounded-l-lg focus:outline-none focus:ring-1 focus:ring-gray-400"
      >
      <button type="submit" class="px-4 py-2 text-white bg-gray-800 rounded-r-lg hover:bg-black">
        <i class="fi fi-rr-search"></i> <!-- or FontAwesome icon -->
        🔍
      </button>
    </form>

    <!-- Actions -->
    <div class="items-center hidden space-x-4 md:flex">

      <!-- Favorites -->
      <a href="<?= base_url('favorites') ?>" class="flex items-center gap-2 text-gray-600 hover:text-red-600" title="Favorites">
        <i class="fa-regular fa-heart"></i> <span class="inline md:hidden">Favorites</span>
      </a>

      <!-- Cart -->
      <a href="<?= base_url('cart') ?>" class="flex items-center gap-2 text-gray-600 hover:text-black" title="Cart">
        <i class="fa-solid fa-cart-shopping"></i> <span class="inline md:hidden">Cart</span>
      </a>

      <!-- Auth Links -->
      <?php if ($auth): ?>
        <div class="relative">
          <a href="<?= base_url('dashboard') ?>" class="block px-4 py-2 text-sm">
            <i class="fa-solid fa-user-circle text-2xl"></i>
          </a>
        </div>
      <?php else: ?>
        <a href="<?= base_url('login') ?>" class="flex items-center gap-1 text-gray-600 hover:text-black">
          <i class="fa-solid fa-right-to-bracket"></i> Login
        </a>
      <?php endif; ?>
    </div>

    <!-- Mobile Menu Button -->
    <button 
      id="menuToggle"
      class="text-gray-700 md:hidden focus:outline-none"
      aria-label="Open menu"
    >
      <i class="fa-solid fa-bars text-2xl"></i>
    </button>
  </div>
</header>

<!-- Sidebar Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black bg-opacity-30"></div>

<!-- Sidebar Drawer -->
<aside 
  id="sidebarDrawer"
  class="fixed top-0 right-0 h-full w-64 bg-white shadow-lg z-50 transform translate-x-full transition-transform duration-300"
>
  <div class="flex items-center justify-between p-4 border-b">
    <span class="text-lg font-semibold">Menu</span>
    <button id="menuClose" class="text-gray-600">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </div>

  <?php if ($auth): ?>
    <div class="p-4 px-4 space-y-2 border-b">
      <a href="<?= base_url('dashboard') ?>" class="flex items-center gap-2 text-sm text-gray-700 hover:underline">
        <i class="fa-solid fa-user-circle"></i> Dashboard
      </a>
      <a href="<?= base_url('favorites') ?>" class="flex items-center gap-2 text-sm text-gray-700 hover:underline">
        <i class="fa-regular fa-heart"></i> Favorites
      </a>
      <a href="<?= base_url('cart') ?>" class="flex items-center gap-2 text-sm text-gray-700 hover:underline">
        <i class="fa-solid fa-cart-shopping"></i> Cart
      </a>
    </div>
  <?php endif; ?>

  <!-- Main Navigation -->
  <nav class="py-2">
    <a href="<?= base_url('about') ?>" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">About Us</a>
    <a href="<?= base_url('contact') ?>" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Contact</a>
  </nav>

  <?php if (!$auth): ?>
    <div class="px-4 pt-4 space-y-2 border-t">
      <a href="<?= base_url('login') ?>" class="block text-sm text-gray-700 hover:underline">Login</a>
    </div>
  <?php endif; ?>
</aside>

<!-- Sidebar JS -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menuToggle");
    const sidebarDrawer = document.getElementById("sidebarDrawer");
    const sidebarOverlay = document.getElementById("sidebarOverlay");
    const menuClose = document.getElementById("menuClose");

    function openSidebar() {
      sidebarDrawer.classList.remove("translate-x-full");
      sidebarOverlay.classList.remove("hidden");
    }

    function closeSidebar() {
      sidebarDrawer.classList.add("translate-x-full");
      sidebarOverlay.classList.add("hidden");
    }

    menuToggle.addEventListener("click", openSidebar);
    menuClose.addEventListener("click", closeSidebar);
    sidebarOverlay.addEventListener("click", closeSidebar);
  });
</script>
