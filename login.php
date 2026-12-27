<?php
require_once __DIR__ . '/config.php';
if(!empty($_SESSION['user'])) redirect($_SESSION['user']['role']==='owner'?'/owner/dashboard.php':'/customer/orders.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=trim($_POST['email']??'');$password=$_POST['password']??'';
 $s=$pdo->prepare("SELECT id,name,email,password_hash,role FROM users WHERE email=?");$s->execute([$email]);$u=$s->fetch();
 if($u&&password_verify($password,$u['password_hash'])){session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];redirect($u['role']==='owner'?'/owner/dashboard.php':'/customer/orders.php');}
 $error='Incorrect email or password.';
}
$pageTitle='Login';include __DIR__.'/includes/header.php';
?>
<section class="max-w-md mx-auto px-5 py-14"><div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-8"><h1 class="display text-3xl">Welcome back</h1><p class="text-stone-500 mt-2">Login to your Singharasa account.</p><?php if($error):?><p class="bg-red-50 text-red-700 rounded-lg p-3 mt-4"><?=e($error)?></p><?php endif;?>
<form method="post" class="space-y-4 mt-6"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div><label class="block text-sm font-semibold mb-1">Email</label><input required type="email" name="email" class="w-full border rounded-xl p-3"></div><div><label class="block text-sm font-semibold mb-1">Password</label><input required type="password" name="password" class="w-full border rounded-xl p-3"></div><button class="w-full bg-rose-900 text-white rounded-xl py-3 font-bold">Login</button></form><p class="text-sm text-center mt-5 text-stone-600">New customer? <a class="text-rose-800 font-bold" href="<?=BASE_URL?>/register.php">Create an account</a></p></div></section>
<?php include __DIR__.'/includes/footer.php';?>
