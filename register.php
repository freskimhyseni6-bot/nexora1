<?php require 'includes/app.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf();
  $n=trim($_POST['name']??''); $m=trim($_POST['email']??''); $p=(string)($_POST['password']??'');
  if($n===''||!filter_var($m,FILTER_VALIDATE_EMAIL)||strlen($p)<8) $err='Enter a name, a valid email and 8 or more characters.';
  else try{ q("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'student')",[$n,$m,password_hash($p,PASSWORD_DEFAULT)]); header('Location: index.php'); exit; }
  catch(PDOException $x){ $err='That email is already registered.'; } }
top('Register'); ?>
<div class="brand"><b>Nexora</b><p class="muted">Learn, take quizzes and earn certificates.</p></div>
<form method="post" class="card" style="max-width:380px;margin:40px auto"><h1>Create account</h1><p class="bad"><?=e($err)?></p><?=csrf()?>
<label>Name<input name="name" maxlength="100" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><button>Create account</button></form>
<?php bottom();
