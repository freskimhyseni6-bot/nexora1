<?php require 'includes/app.php'; $u=user(); $page=$_GET['page']??'password'; $admin=$u['role']==='admin';
if(($page!=='password' && $u['role']==='student') || ($page==='users' && !$admin)){ http_response_code(403); exit('Not allowed.'); }
// teachers may only touch their own quizzes
$own=fn($id)=>q('SELECT * FROM quizzes WHERE id=? AND (teacher_id=? OR ?)',[(int)$id,$u['id'],(int)$admin])->fetch();
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf();
  $p=array_map(fn($v)=>trim((string)$v),$_POST); $do=$p['do']??''; $msg='Saved.';
  $need=function(...$k)use($p){ foreach($k as $x) if(($p[$x]??'')==='') exit('Fill in every field, then go back and try again.'); };
  try{
    if($page==='password'){
      if(!password_verify($p['old']??'',$u['password']) || strlen($p['new']??'')<8) $msg='Check your current password. The new one needs 8 or more characters.';
      else q('UPDATE users SET password=? WHERE id=?',[password_hash($p['new'],PASSWORD_DEFAULT),$u['id']]);
    } elseif($do==='user' && $admin){ $need('name','email','password','role');
      if(strlen($p['password'])<8) $msg='Password needs 8 or more characters.';
      else q('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)',[$p['name'],$p['email'],password_hash($p['password'],PASSWORD_DEFAULT),$p['role']]);
    } elseif($do==='toggle' && $admin) q('UPDATE users SET active=1-active WHERE id=? AND id<>?',[$p['id'],$u['id']]);
    elseif($do==='news'){ $need('title','body'); q('INSERT INTO announcements(title,body) VALUES(?,?)',[$p['title'],$p['body']]); }
    elseif($do==='quiz'){ $need('title','subject','minutes','pass');
      q('INSERT INTO quizzes(teacher_id,title,subject,minutes,pass_pct) VALUES(?,?,?,?,?)',[$u['id'],$p['title'],$p['subject'],max(1,(int)$p['minutes']),min(100,max(1,(int)$p['pass']))]); }
    elseif($do==='delete' && $own($p['id'])) q('DELETE FROM quizzes WHERE id=?',[$p['id']]);
    elseif($do==='question' && $own($p['id'])){ $need('body','a','b','c','d','correct');
      if(one('SELECT COUNT(*) FROM attempts WHERE quiz_id=?',[$p['id']])) $msg='Students have started this quiz, so its questions are locked.';
      else q('INSERT INTO questions(quiz_id,body,a,b,c,d,correct,explanation) VALUES(?,?,?,?,?,?,?,?)',[$p['id'],$p['body'],$p['a'],$p['b'],$p['c'],$p['d'],$p['correct'],$p['explanation']??'']); }
    else $msg='Nothing changed.';
  }catch(PDOException $x){ $msg='Could not save. The email may already be in use.'; }
}
function field($name,$label,$type='text'){ echo "<label>$label<input name=\"$name\" type=\"$type\" required></label>"; }
top(ucfirst($page),$u); echo '<p role="status" class="ok">'.e($msg).'</p>';
if($page==='password'): ?>
<form method="post" class="card"><h2>Change password</h2><?=csrf()?><?php field('old','Current password','password'); field('new','New password','password'); ?><button>Change password</button></form>
<?php elseif($page==='users'): ?>
<form method="post" class="card"><h2>Add a user</h2><?=csrf()?><input type="hidden" name="do" value="user"><?php field('name','Name'); field('email','Email','email'); field('password','Password','password'); ?>
<label>Role<select name="role"><option value="student">Student</option><option value="teacher">Teacher</option><option value="admin">Admin</option></select></label><button>Add user</button></form>
<div class="card scroll"><table><?php foreach(q('SELECT * FROM users ORDER BY role,name') as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['email'])?></td><td><?=e($r['role'])?></td><td><form method="post"><?=csrf()?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="<?=$r['active']?'red':''?>"><?=$r['active']?'Deactivate':'Activate'?></button></form></td></tr><?php endforeach ?></table></div>
<?php elseif($page==='news'): ?>
<form method="post" class="card"><h2>Publish an announcement</h2><?=csrf()?><input type="hidden" name="do" value="news"><?php field('title','Title'); field('body','Message'); ?><button>Publish</button></form>
<?php else: ?>
<form method="post" class="card"><h2>Create a quiz</h2><?=csrf()?><input type="hidden" name="do" value="quiz"><?php field('title','Title'); field('subject','Subject'); field('minutes','Minutes','number'); field('pass','Pass mark (%)','number'); ?><button>Create quiz</button></form>
<?php foreach(q('SELECT * FROM quizzes WHERE teacher_id=? OR ? ORDER BY id DESC',[$u['id'],(int)$admin])->fetchAll() as $z): ?>
<div class="card"><h3><?=e($z['title'])?></h3><p class="muted"><?=(int)one('SELECT COUNT(*) FROM questions WHERE quiz_id=?',[$z['id']])?> questions</p>
<details><summary>Add a question</summary><form method="post"><?=csrf()?><input type="hidden" name="do" value="question"><input type="hidden" name="id" value="<?=$z['id']?>"><?php field('body','Question'); foreach(['a','b','c','d'] as $k) field($k,'Option '.strtoupper($k)); ?>
<label>Correct option<select name="correct"><option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option></select></label><label>Explanation<input name="explanation"></label><button>Add question</button></form></details>
<details><summary>Delete quiz</summary><form method="post"><?=csrf()?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?=$z['id']?>"><p>This also removes its results.</p><button class="red">Delete <?=e($z['title'])?></button></form></details></div>
<?php endforeach; endif; bottom();
