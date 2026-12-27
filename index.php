<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
$stmt = $pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC LIMIT 1");
$product = $stmt->fetch();
?>
<section class="bg-[#4b1029] text-white overflow-hidden">
 <div class="max-w-7xl mx-auto px-5 py-12 md:py-16 grid md:grid-cols-[.9fr_1.1fr] gap-9 md:gap-12 items-center">
  <div class="order-2 md:order-1">
   <p class="uppercase tracking-[.25em] text-amber-200 text-xs font-bold mb-4">Singharasa Products</p>
   <h1 class="display text-4xl md:text-5xl lg:text-6xl leading-tight">Bring home the joy of <span class="gold">puff pastry.</span></h1>
   <p class="text-rose-100 mt-5 max-w-lg leading-7">Quality Singharasa Puff Pastry Sheets for delicious sweet and savoury creations. Easy to prepare and ready for your favourite recipes.</p>
   <div class="flex flex-wrap gap-3 mt-7">
    <a href="<?= BASE_URL ?>/products.php" class="bg-amber-300 text-rose-950 px-6 py-3 rounded-full font-bold hover:bg-amber-200 transition">View Product</a>
    <a href="<?= BASE_URL ?>/about.php" class="border border-white/40 px-6 py-3 rounded-full hover:bg-white/10 transition">About Us</a>
   </div>
  </div>
  <div class="order-1 md:order-2">
   <img src="<?= BASE_URL ?>/assets/images/pastry-hero.webp" alt="Golden puff pastry creations and fresh pastry sheets" class="w-full h-64 sm:h-80 md:h-[420px] object-cover rounded-[1.75rem] shadow-2xl ring-1 ring-white/20">
  </div>
 </div>
</section>
<section class="max-w-7xl mx-auto px-5 py-14 md:py-16">
 <div class="text-center max-w-2xl mx-auto"><p class="text-rose-700 uppercase tracking-widest text-xs font-bold">Why Singharasa</p><h2 class="display text-3xl md:text-4xl mt-2">A simple start to something delicious</h2><p class="text-stone-600 mt-4">Explore our pastry sheets, place your order online and keep track of your order with ease.</p></div>
 <div class="grid sm:grid-cols-3 gap-5 mt-9">
  <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm"><div class="text-3xl">🥐</div><h3 class="font-bold mt-3">Quality pastry sheets</h3><p class="text-sm text-stone-600 mt-2">A versatile pastry sheet product for sweet and savoury baking.</p></div>
  <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm"><div class="text-3xl">🛒</div><h3 class="font-bold mt-3">Easy online ordering</h3><p class="text-sm text-stone-600 mt-2">Choose your pack quantity and submit an order online.</p></div>
  <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm"><div class="text-3xl">🧾</div><h3 class="font-bold mt-3">Clear order receipts</h3><p class="text-sm text-stone-600 mt-2">View your order details and print a neat receipt.</p></div>
 </div>
 <?php if ($product): ?>
 <div class="mt-12 bg-white rounded-3xl border border-rose-100 p-5 md:p-8 grid md:grid-cols-2 gap-7 md:gap-10 items-center shadow-sm">
  <div class="bg-[#fffaf7] rounded-2xl p-3"><img src="<?= BASE_URL ?>/assets/images/pastry-sheet-product.webp?v=3" alt="Singharasa puff pastry sheet product" class="rounded-xl w-full h-64 md:h-80 object-cover object-center"></div>
  <div><p class="text-xs uppercase tracking-widest text-rose-700 font-bold">Our product</p><h2 class="display text-3xl md:text-4xl mt-2"><?= e($product['name']) ?></h2><p class="text-stone-600 mt-3 leading-7">Singharasa Puff Pastry Sheet pack. Each pack contains 50 sheets. Keep frozen and follow the preparation instructions printed on the product packet.</p><div class="flex items-center gap-3 mt-5"><span class="text-2xl font-bold text-rose-950">Rs. <?= number_format((float)$product['price'],2) ?></span><span class="text-xs bg-rose-50 text-rose-800 px-3 py-1 rounded-full">50 sheets</span></div><a href="<?= BASE_URL ?>/products.php" class="inline-block mt-5 bg-rose-900 text-white rounded-full px-6 py-3 font-semibold hover:bg-rose-800 transition">View Product Details</a></div>
 </div>
 <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
