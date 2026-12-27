<?php require_once __DIR__ . '/config.php'; $pageTitle='About Us'; include __DIR__.'/includes/header.php'; ?>
<section class="max-w-5xl mx-auto px-5 py-16">
 <p class="text-xs uppercase tracking-widest text-rose-700 font-bold">Our business</p>
 <h1 class="display text-4xl mt-2">About Singharasa Products</h1>
 <p class="text-stone-600 leading-8 mt-6">Singharasa Products is based at Baddegama Road, Gonapinuwala, Hikkaduwa. This website helps customers learn about our puff pastry sheet product and place orders online.</p>
 <div class="grid md:grid-cols-2 gap-8 mt-10 items-center">
  <img src="<?= BASE_URL ?>/assets/images/brand-emblem.webp" onerror="this.style.display='none'" alt="Singharasa emblem" class="max-h-72 mx-auto object-contain">
  <div class="bg-white border border-rose-100 rounded-2xl p-6"><h2 class="font-bold text-xl">Product information</h2><p class="text-stone-600 mt-3">The supplied packet identifies a 50-sheet puff pastry pack. Listed ingredients include wheat flour, water, pastry margarine, sugar, vegetable fat and salt.</p><p class="text-sm text-stone-500 mt-3">Storage and preparation: Keep frozen. Follow the instructions printed on the product packaging.</p><p class="text-sm mt-4 font-semibold">Contact: 0707 43 43 45</p></div>
 </div>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>
