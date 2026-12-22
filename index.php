<?php require 'includes/app.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    check_csrf();
    if(isset($_POST['logout'])){ $_SESSION=[]; session_destroy(); header('Location: index.php'); exit; }
    $u=q('SELECT * FROM users WHERE email=? AND active=1',[trim($_POST['email']??'')])->fetch();
    if($u && password_verify($_POST['password']??'', $u['password'])){
        session_regenerate_id(true); $_SESSION['uid']=$u['id']; header('Location: dashboard.php'); exit;
    }
    sleep(1); $err='Email or password is incorrect.';
}
top('Sign in'); ?>
<div class="brand"><b>Nexora</b><p class="muted">Learn, take quizzes and earn certificates.</p></div>
<form method="post" class="card" style="max-width:380px;margin:40px auto"><h1>Sign in</h1><p class="bad"><?=e($err)?></p><?=csrf()?>
<label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label>
<button>Sign in</button><p><a href="register.php">Create a student account</a></p></form>
<?php bottom();
