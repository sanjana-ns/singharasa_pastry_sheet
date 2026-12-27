<?php
require_once __DIR__ . '/config.php';
if (!isset($_SESSION['cart'])) $_SESSION['cart']=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 if (isset($_POST['remove_id'])) unset($_SESSION['cart'][(int)$_POST['remove_id']]);
 elseif (isset($_POST['product_id'])) {
  $id=(int)$_POST['product_id']; $qty=max(1,(int)($_POST['quantity']??1));
  $check=$pdo->prepare("SELECT id FROM products WHERE id=? AND is_active=1"); $check->execute([$id]);
  if($check->fetch()) $_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+$qty;
 }
 redirect('/cart.php');
}
$pageTitle='Shopping Cart'; include __DIR__.'/includes/header.php';
$items=[]; $total=0;
if($_SESSION['cart']) {
 $ids=array_keys($_SESSION['cart']); $marks=implode(',',array_fill(0,count($ids),'?'));
 $s=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1"); $s->execute($ids);
 foreach($s->fetchAll() as $p){$p['quantity']=$_SESSION['cart'][$p['id']];$p['line_total']=$p['quantity']*$p['price'];$total+=$p['line_total'];$items[]=$p;}
}
?>
<section class="max-w-4xl mx-auto px-5 py-12"><h1 class="display text-4xl">Your Cart</h1>
 <?php if(!$items): ?><div class="bg-white p-8 rounded-2xl mt-6 text-center"><p>Your cart is empty.</p><a class="inline-block mt-4 text-rose-800 font-bold" href="<?= BASE_URL ?>/products.php">Browse products →</a></div>
 <?php else: ?>
 <div class="bg-white rounded-2xl border border-rose-100 mt-6 divide-y">
 <?php foreach($items as $item): ?><div class="p-5 flex items-center justify-between gap-4"><div><b><?= e($item['name']) ?></b><p class="text-sm text-stone-500"><?= $item['quantity'] ?> × Rs. <?= number_format((float)$item['price'],2) ?></p></div><div class="text-right"><b>Rs. <?= number_format((float)$item['line_total'],2) ?></b><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="remove_id" value="<?= (int)$item['id'] ?>"><button class="text-xs text-red-600 mt-1">Remove</button></form></div></div><?php endforeach; ?>
 </div>
 <div class="text-right mt-6"><p class="text-stone-500">Subtotal</p><p class="text-3xl font-bold">Rs. <?= number_format($total,2) ?></p><a href="<?= BASE_URL ?>/checkout.php" class="inline-block mt-4 bg-rose-900 text-white rounded-full px-8 py-3 font-bold">Continue to Checkout</a></div>
 <?php endif; ?>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>
