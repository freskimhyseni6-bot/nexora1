<?php require 'includes/app.php'; $u=user();
if($u['role']!=='student'){ http_response_code(403); exit('Students only.'); }
$z=q('SELECT * FROM quizzes WHERE id=?',[(int)($_GET['quiz']??0)])->fetch();
if(!$z){ http_response_code(404); exit('Quiz not found.'); }
$find=fn()=>q('SELECT *, TIMESTAMPDIFF(SECOND,NOW(),ends_at) secs_left FROM attempts WHERE user_id=? AND quiz_id=?',[$u['id'],$z['id']])->fetch();
$a=$find();
if(!$qs=q('SELECT id FROM questions WHERE quiz_id=?',[$z['id']])->fetchAll()){ exit('This quiz has no questions yet.'); }
if(!$a && $_SERVER['REQUEST_METHOD']==='POST'){ check_csrf();
    q('INSERT IGNORE INTO attempts(user_id,quiz_id,ends_at) VALUES(?,?,DATE_ADD(NOW(),INTERVAL ? MINUTE))',[$u['id'],$z['id'],$z['minutes']]); $a=$find(); }
$qs=q('SELECT * FROM questions WHERE quiz_id=? ORDER BY id',[$z['id']])->fetchAll();
if(!$a){ top($z['title'],$u); ?>
<div class="card"><h1><?=e($z['title'])?></h1><p>You have <?=$z['minutes']?> minutes. The timer keeps running if you leave.</p>
<form method="post"><?=csrf()?><button>Start exam</button></form></div><?php bottom(); exit; }
if(!$a['submitted_at']){
    $post=$_SERVER['REQUEST_METHOD']==='POST';
    if($post) check_csrf();
    // answers accepted only until the deadline (5 s network grace)
    if($post && isset($_POST['ans']) && $a['secs_left']>=-5) foreach($qs as $x){
        $c=$_POST['ans'][$x['id']]??null;
        if(in_array($c,['a','b','c','d'],true)) q('REPLACE INTO answers(attempt_id,question_id,choice) VALUES(?,?,?)',[$a['id'],$x['id'],$c]);
    }
    if(isset($_POST['autosave'])){ http_response_code($a['secs_left']>=-5?204:409); exit; }
}
$saved=q('SELECT question_id,choice FROM answers WHERE attempt_id=?',[$a['id']])->fetchAll(PDO::FETCH_KEY_PAIR);
if(!$a['submitted_at'] && (isset($_POST['finish']) || $a['secs_left']<=0)){
    $score=0; $total=0;
    foreach($qs as $x){ $total+=$x['points']; if(($saved[$x['id']]??'')===$x['correct']) $score+=$x['points']; }
    q('UPDATE attempts SET score=?,total=?,submitted_at=NOW() WHERE id=? AND submitted_at IS NULL',[$score,$total,$a['id']]);
    header('Location: exam.php?quiz='.$z['id']); exit;
}
top($z['title'],$u); echo '<h1>'.e($z['title']).'</h1>';
if($a['submitted_at']){
    $pct=$a['total']?round($a['score']/$a['total']*100):0;
    echo '<h2 class="'.($pct>=$z['pass_pct']?'ok">Passed':'bad">Not passed')." with $pct%</h2>";
    foreach($qs as $x){ $c=$saved[$x['id']]??null;
        echo '<div class="card"><p>'.e($x['body']).'</p><p class="'.($c===$x['correct']?'ok':'bad').'">Your answer: '.e($c?$x[$c]:'none').'</p><p>Correct answer: '.e($x[$x['correct']]).'</p><p class="muted">'.e($x['explanation']).'</p></div>'; }
    bottom(); exit;
}
mt_srand($a['id']); shuffle($qs); // same order after reload ?>
<div id="timer" role="timer"></div><form method="post" id="exam"><?=csrf()?>
<?php foreach($qs as $i=>$x): $keys=['a','b','c','d']; shuffle($keys); ?>
<fieldset class="card"><legend><?=$i+1?>. <?=e($x['body'])?></legend>
<?php foreach($keys as $k): ?><label class="opt"><input type="radio" name="ans[<?=$x['id']?>]" value="<?=$k?>" <?=($saved[$x['id']]??'')===$k?'checked':''?>> <?=e($x[$k])?></label><?php endforeach ?>
</fieldset><?php endforeach ?>
<button name="finish" value="1" onclick="return this.dataset.sure||(this.dataset.sure=1,this.textContent='Press again to submit',false)">Submit exam</button></form>
<script>
const f=document.getElementById('exam'),t=document.getElementById('timer'),end=Date.now()+<?=(int)$a['secs_left']?>*1000;
let note='';
async function save(){const d=new FormData(f);d.append('autosave','1');
 try{const r=await fetch(location.href,{method:'POST',body:d});note=r.ok?'Answers saved':'Save failed'}catch{note='Offline, not saved'}}
f.addEventListener('change',save);setInterval(save,20000);
const tick=setInterval(()=>{const s=Math.max(0,Math.ceil((end-Date.now())/1000));
 t.textContent=`Time left ${Math.floor(s/60)}:${String(s%60).padStart(2,'0')}. ${note}`;
 if(!s){clearInterval(tick);const h=document.createElement('input');h.type='hidden';h.name='finish';h.value=1;f.append(h);f.submit()}},500);
</script>
<?php bottom();
