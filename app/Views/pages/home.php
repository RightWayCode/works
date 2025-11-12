<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="relative py-24 overflow-hidden text-white bg-gradient-to-r from-indigo-600 to-purple-600">
  <div class="absolute inset-0 bg-[url('/images/banner.jpg')] bg-cover bg-center opacity-20 z-0"></div>
  <div class="container relative z-10 max-w-3xl px-6 mx-auto text-center">
    <span class="inline-block px-4 py-1 mb-4 text-sm font-semibold text-indigo-600 bg-white rounded-full shadow-md">
      New Arrival
    </span>
    <h1 class="mb-4 text-4xl font-extrabold leading-tight sm:text-5xl md:text-6xl">
      <?= esc($promo) ?>
    </h1>
    <p class="mb-8 text-lg text-gray-200 sm:text-xl">
      <?= esc($tagline) ?>
    </p>
    <a href="<?= esc($button_link) ?>"
      class="inline-block px-8 py-3 font-semibold text-indigo-700 transition duration-300 bg-white rounded-full shadow-lg hover:bg-gray-900 hover:text-white">
      Shop Now
    </a>
  </div>
</section>

<!-- Categories -->
<section class="px-4 py-16 mx-auto max-w-7xl">
  <h2 class="mb-10 text-3xl font-bold text-center">Shop by Category</h2>
  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3">
    <?php foreach ($categories as $cat): ?>
      <a href="<?= esc($cat['link']) ?>" class="relative overflow-hidden transition duration-300 shadow-lg group rounded-xl hover:shadow-2xl">
        <img src="<?= esc($cat['image']) ?>" alt="<?= esc($cat['name']) ?>"
          class="object-cover w-full h-72 transition duration-500 ease-in-out transform group-hover:scale-110" />
        <div class="absolute inset-0 bg-black opacity-40 group-hover:bg-opacity-60 transition duration-300"></div>
        <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-white backdrop-blur-sm bg-black/30 rounded-xl">
          <h3 class="text-2xl font-bold drop-shadow"><?= esc($cat['name']) ?></h3>
          <p class="mt-1 text-sm text-gray-200 drop-shadow-sm">
            Explore latest <?= strtolower(esc($cat['name'])) ?> fashion
          </p>
          <button class="px-5 py-2 mt-4 text-sm font-medium text-black transition bg-white rounded-full shadow hover:bg-indigo-700 hover:text-white">
            Shop Now →
          </button>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- Features -->
<section class="px-4 py-6 bg-gray-50">
  <div class="grid grid-cols-1 gap-4 text-center md:grid-cols-3">
    <div>
      <p class="text-lg font-semibold">🚚 Free Shipping</p>
      <p class="text-sm text-gray-600">On all orders above $50</p>
    </div>
    <div>
      <p class="text-lg font-semibold">💳 Secure Checkout</p>
      <p class="text-sm text-gray-600">Safe and encrypted payment</p>
    </div>
    <div>
      <p class="text-lg font-semibold">📞 24/7 Support</p>
      <p class="text-sm text-gray-600">We’re here to help anytime</p>
    </div>
  </div>
</section>

<?= $this->endSection() ?>