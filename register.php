<?php
require_once __DIR__ . '/config.php';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$password=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8)$error='Enter valid details. Password must contain at least 8 characters.';
 else{try{$s=$pdo->prepare("INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?, 'customer')");$s->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);redirect('/login.php?registered=1');}catch(PDOException $e){$error='This email may already be registered.';}}
}
$pageTitle='Register';include __DIR__.'/includes/header.php';
?>
<section class="max-w-md mx-auto px-5 py-14"><div class="bg-white rounded-3xl border border-rose-100 p-8"><h1 class="display text-3xl">Create account</h1><?php if($error):?><p class="bg-red-50 text-red-700 p-3 rounded-lg mt-4"><?=e($error)?></p><?php endif;?>
<form method="post" class="space-y-4 mt-6"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div><label class="block text-sm font-semibold mb-1">Full name</label><input required name="name" class="w-full border rounded-xl p-3"></div><div><label class="block text-sm font-semibold mb-1">Email</label><input required type="email" name="email" class="w-full border rounded-xl p-3"></div><div><label class="block text-sm font-semibold mb-1">Phone</label><input name="phone" class="w-full border rounded-xl p-3"></div><div><label class="block text-sm font-semibold mb-1">Password (minimum 8 characters)</label><input required minlength="8" type="password" name="password" class="w-full border rounded-xl p-3"></div><button class="w-full bg-rose-900 text-white rounded-xl py-3 font-bold">Register</button></form></div></section>
<?php include __DIR__.'/includes/footer.php';?>
