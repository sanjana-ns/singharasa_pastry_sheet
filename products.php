<?php
require_once __DIR__ . '/config.php';
$pageTitle='Products';
$products=$pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC")->fetchAll();
include __DIR__.'/includes/header.php';
?>
<section class="max-w-7xl mx-auto px-5 py-12">
 <p class="text-xs uppercase tracking-widest text-rose-700 font-bold">Shop online</p><h1 class="display text-4xl mt-2">Our Products</h1>
 <p class="text-stone-600 mt-3">Choose your pastry sheet pack and quantity.</p>
 <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
 <?php foreach($products as $p): ?>
  <article class="bg-white rounded-3xl overflow-hidden border border-rose-100 shadow-sm">
   <img src="<?= BASE_URL ?>/assets/images/pastry-sheet-product.webp?v=3" class="w-full h-56 object-cover object-center" alt="<?= e($p['name']) ?>">
   <div class="p-6"><h2 class="font-bold text-xl"><?= e($p['name']) ?></h2><p class="text-sm text-stone-600 mt-2"><?= e($p['description']) ?></p><p class="text-2xl font-bold mt-4">Rs. <?= number_format((float)$p['price'],2) ?></p>
    <form action="<?= BASE_URL ?>/cart.php" method="post" class="mt-5 flex gap-3">
     <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
     <input data-qty type="number" name="quantity" min="1" value="1" class="w-20 border border-stone-300 rounded-xl px-3">
     <button class="flex-1 bg-rose-900 text-white rounded-xl px-4 py-3 font-semibold hover:bg-rose-800">Add to Cart</button>
    </form>
   </div>
  </article>
 <?php endforeach; ?>
 </div>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>
