<?php
require __DIR__.'/../config/database.php';
session_start(['name'=>'nexora','cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function q($sql,$p=[]){ $s=db()->prepare($sql); $s->execute($p); return $s; }
function one($sql,$p=[]){ return q($sql,$p)->fetchColumn(); }
function csrf(){ $_SESSION['t'] ??= bin2hex(random_bytes(32)); return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">'; }
function check_csrf(){ if(!hash_equals($_SESSION['t']??'', (string)($_POST['t']??''))){ http_response_code(403); exit('Session expired. Reload the page.'); } }
function user(){
    $u = empty($_SESSION['uid']) ? null : q('SELECT * FROM users WHERE id=? AND active=1',[$_SESSION['uid']])->fetch();
    if(!$u){ header('Location: index.php'); exit; }
    return $u;
}
function top($title,$u=null){ ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> | Examly</title><style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap');
*{box-sizing:border-box}body{margin:0;background:#080B14;color:#F5F7FF;font:15px/1.55 system-ui,sans-serif}a{color:#42A5FF}
aside{position:fixed;inset:0 auto 0 0;width:220px;background:#0D1322;border-right:1px solid #1d2a44;padding:22px 14px;display:flex;flex-direction:column;gap:6px}
aside b{font-size:24px;margin:0 10px 18px;color:#42A5FF}aside a{color:#929DB2;text-decoration:none;padding:10px;border-radius:8px}aside a:hover,aside a.on{background:#14213a;color:#fff}
main{max-width:1100px;padding:28px}body.in main{margin-left:220px}
.card{background:#111A2B;border:1px solid #1d2a44;border-radius:14px;padding:20px;margin-bottom:16px;min-width:0}
.hero{background:linear-gradient(120deg,#163d86,#111A2B)}
.grid{display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
.num{font-size:30px;font-weight:700;display:block}.muted{color:#929DB2}
button,.btn{background:#287BFF;color:#fff;border:0;border-radius:8px;padding:9px 16px;font:inherit;cursor:pointer;text-decoration:none;display:inline-block}
.red{background:#FF5C70}input,select,textarea{width:100%;padding:10px;margin:4px 0 12px;background:#080B14;color:inherit;border:1px solid #2b3a5c;border-radius:8px;font:inherit}
input[type=radio]{width:auto;margin:0 6px 0 0}label.opt{display:block;padding:10px;border:1px solid #2b3a5c;border-radius:8px;margin-top:8px}
table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:9px;border-bottom:1px solid #1d2a44}.scroll{overflow-x:auto}
.ok{color:#20C997}.bad{color:#FF5C70}#timer{position:sticky;top:0;background:#0D1322;padding:12px;color:#FFB547;font-weight:700}
@media(max-width:760px){aside{position:static;width:auto;flex-direction:row;flex-wrap:wrap}body.in main{margin:0;padding:16px}}
body{background:radial-gradient(circle at 70% 0,#10204a,#050812 60%) fixed}main{max-width:1280px}
.card{background:#0b1226e6;border-color:#22386b;box-shadow:inset 0 0 30px #287bff12}aside{background:#080e1f}aside a.on{box-shadow:inset 3px 0 #42A5FF}
.num{text-shadow:0 0 18px #42A5FF}.two{display:grid;gap:16px;grid-template-columns:2fr 1fr}@media(max-width:900px){.two{grid-template-columns:1fr}}
.tile{border-radius:8px;padding:12px}
body{font-family:Sora,system-ui,sans-serif;min-height:100vh;background:radial-gradient(circle at 15% 10%,#3b1d8f66,transparent 40%),radial-gradient(circle at 85% 15%,#0a6cff55,transparent 40%),radial-gradient(circle at 60% 95%,#00c2a833,transparent 40%),#060a17 fixed}
body.in main{max-width:1360px;margin:0 0 0 220px}
body:not(.in) main{max-width:none;min-height:100vh;display:grid;place-content:center;justify-items:center;padding:20px}
body:not(.in) form.card{width:min(420px,calc(100vw - 40px));max-width:none!important;margin:0!important;padding:36px;border-radius:22px;box-shadow:0 0 60px #287bff40}
.brand{text-align:center;margin-bottom:22px}.brand b{font-size:44px;background:linear-gradient(90deg,#42e8ff,#7b7bff,#d06bff);-webkit-background-clip:text;background-clip:text;color:transparent}
.card{background:linear-gradient(160deg,#14204299,#0a1024ee);border:1px solid #6aa0ff33;border-radius:18px;backdrop-filter:blur(10px);box-shadow:0 12px 34px #0006}
button,.btn{background:linear-gradient(90deg,#287bff,#8b4dff);font-weight:600;border-radius:10px;box-shadow:0 6px 20px #4b5cff55}button:hover,.btn:hover{filter:brightness(1.18)}
form.card>button{width:100%;padding:13px}.red{background:#e0455a}input:focus,select:focus{outline:2px solid #42a5ff}
.hero{padding:34px;background:linear-gradient(110deg,#2456d6,#6b2fc9 60%,#11152e)}.hero h1{margin:0 0 6px;font-size:32px}
.grid>.card:nth-child(4n+1){border-top:3px solid #42a5ff}.grid>.card:nth-child(4n+2){border-top:3px solid #a35cff}
.grid>.card:nth-child(4n+3){border-top:3px solid #20c997}.grid>.card:nth-child(4n){border-top:3px solid #ffb547}
.num{font-size:36px}aside b{background:linear-gradient(90deg,#42e8ff,#d06bff);-webkit-background-clip:text;background-clip:text;color:transparent}
aside a.on{background:linear-gradient(90deg,#287bff44,#8b4dff22)}
@media(max-width:760px){body.in main{margin:0}}
</style></head><body class="<?=$u?'in':''?>"><?php if($u): $here=$_GET['page']??'';
$links=[''=>'Dashboard'];
if($u['role']!=='student') $links+=['quizzes'=>'Quizzes','news'=>'Announcements'];
if($u['role']==='admin') $links['users']='Users';
$links['password']='My password';
$links=array_slice($links,0,1,true)+['leaders'=>'Leaderboard','certs'=>'Certificates']+$links; ?>
<aside><b>Nexora</b><?php foreach($links as $k=>$v): ?><a class="<?=$here===$k?'on':''?>" href="<?=!$k?'dashboard.php':(in_array($k,['leaders','certs'])?'more.php':'manage.php')."?page=$k"?>"><?=$v?></a><?php endforeach ?>
<form method="post" action="index.php" style="margin-top:auto"><?=csrf()?><p class="muted"><?=e($u['name'])?></p><button name="logout">Sign out</button></form></aside><?php endif ?><main>
<?php }
function bottom(){ echo '</main></body></html>'; }
