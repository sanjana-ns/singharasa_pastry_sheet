<?php
require_once __DIR__ . '/config.php'; require_login();
if(empty($_SESSION['cart'])) redirect('/cart.php');
$ids=array_keys($_SESSION['cart']); $marks=implode(',',array_fill(0,count($ids),'?'));
$s=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1");$s->execute($ids);$items=$s->fetchAll();$total=0;
foreach($items as $p)$total+=(float)$p['price']*(int)$_SESSION['cart'][$p['id']];
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $method=$_POST['fulfilment']??'pickup'; $payment=$_POST['payment_method']??'cash';
 if(!in_array($method,['pickup','bus'],true)||!in_array($payment,['cash','bank_transfer','card_at_shop'],true))$error='Please select valid options.';
 else {
  try{
   $pdo->beginTransaction();
   $ins=$pdo->prepare("INSERT INTO orders(user_id,total_amount,fulfilment,payment_method,notes,status) VALUES(?,?,?,?,?,'Pending')");
   $ins->execute([$_SESSION['user']['id'],$total,$method,$payment,trim($_POST['notes']??'')]);
   $orderId=(int)$pdo->lastInsertId();
   $oi=$pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)");
   foreach($items as $p)$oi->execute([$orderId,$p['id'],$_SESSION['cart'][$p['id']],$p['price']]);
   $pdo->commit();unset($_SESSION['cart']);redirect('/customer/orders.php?placed='.$orderId);
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error='Could not place order. Please try again.';}
 }
}
$pageTitle='Checkout';include __DIR__.'/includes/header.php';
?>
<section class="max-w-3xl mx-auto px-5 py-12"><h1 class="display text-4xl">Checkout</h1><p class="text-stone-600 mt-2">Confirm your order details.</p>
 <?php if($error): ?><p class="bg-red-50 text-red-700 p-3 rounded-xl mt-4"><?= e($error) ?></p><?php endif; ?>
 <form method="post" class="bg-white border border-rose-100 rounded-2xl p-6 mt-6 space-y-5">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <div><label class="block font-semibold mb-2">Collection / fulfilment</label><select name="fulfilment" class="w-full border rounded-xl p-3"><option value="pickup">Collect from shop</option><option value="bus">Send by highway bus (confirm with shop)</option></select><p class="text-xs text-stone-500 mt-1">Regular home delivery is not available. Bus dispatch must be arranged with the shop.</p></div>
  <div><label class="block font-semibold mb-2">Payment method</label><select name="payment_method" class="w-full border rounded-xl p-3"><option value="cash">Cash</option><option value="bank_transfer">Bank transfer (confirm with shop)</option><option value="card_at_shop">Card at shop</option></select><p class="text-xs text-stone-500 mt-1">This version records the selected payment method; it does not process online card payments.</p></div>
  <div><label class="block font-semibold mb-2">Additional notes</label><textarea name="notes" rows="3" class="w-full border rounded-xl p-3" placeholder="Any order instructions..."></textarea></div>
  <div class="border-t pt-4 flex justify-between text-xl font-bold"><span>Order total</span><span>Rs. <?= number_format($total,2) ?></span></div>
  <button class="w-full bg-rose-900 text-white rounded-xl py-3 font-bold">Place Order</button>
 </form>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>
