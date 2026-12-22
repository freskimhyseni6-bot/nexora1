<?php require 'includes/app.php'; $u=user(); $st=$u['role']==='student';
$w=$u['role']==='admin'?'1':($st?'a.user_id=':'z.teacher_id=').(int)$u['id'];
$rows=q("SELECT s.name,z.title,z.subject,z.pass_pct,ROUND(a.score/a.total*100) pct,a.submitted_at FROM attempts a JOIN users s ON s.id=a.user_id JOIN quizzes z ON z.id=a.quiz_id WHERE a.submitted_at IS NOT NULL AND $w ORDER BY a.submitted_at")->fetchAll();
$n=count($rows); $passed=0; $months=[]; $subs=[];
foreach($rows as $r){ $passed+=$r['pct']>=$r['pass_pct']; $months[substr($r['submitted_at'],0,7)][]=$r['pct']; $subs[$r['subject']][]=$r['pct']; }
$avg=fn($x)=>$x?round(array_sum($x)/count($x)):0;
$quizzes=$st?q('SELECT z.*,a.id aid,a.submitted_at FROM quizzes z LEFT JOIN attempts a ON a.quiz_id=z.id AND a.user_id=? WHERE EXISTS(SELECT 1 FROM questions WHERE quiz_id=z.id)',[$u['id']])->fetchAll():[];
$todo=array_filter($quizzes,fn($z)=>!$z['submitted_at']);
usort($todo,fn($x,$y)=>$avg($subs[$x['subject']]??[])<=>$avg($subs[$y['subject']]??[]));
top('Dashboard',$u); ?>
<div class="card hero"><h1>Welcome back, <?=e($u['name'])?></h1><p><?=$st?'Pick a quiz, earn XP and collect certificates.':'See how your students are doing.'?></p></div>
<div class="grid"><?php foreach(['Exams finished'=>$n,'Average score'=>$avg(array_column($rows,'pct')).'%','Passed'=>$passed,'XP earned'=>(int)array_sum(array_column($rows,'pct'))] as $k=>$v): ?><div class="card"><span class="num"><?=$v?></span><span class="muted"><?=$k?></span></div><?php endforeach ?></div>
<div class="two"><div class="card"><h2>Average score by month</h2><canvas id="line"></canvas></div><div class="card"><h2>Outcomes</h2><canvas id="ring"></canvas></div></div>
<div class="two"><div class="card"><h2>Subject mastery</h2><div class="grid"><?php foreach($subs as $k=>$x): $m=$avg($x); ?><div class="tile" style="background:rgba(66,100,255,<?=.15+$m/130?>)"><?=e($k)?><span class="num"><?=$m?>%</span></div><?php endforeach ?></div><?php if(!$subs): ?><p class="muted">Finish a quiz to see your mastery.</p><?php endif ?></div>
<div class="card"><h2><?=$st?'Recommended next':'Announcements'?></h2><?php if($st): foreach(array_slice($todo,0,4) as $z): ?><p><a href="exam.php?quiz=<?=$z['id']?>"><?=e($z['title'])?></a><br><span class="muted"><?=e($z['subject'])?></span></p><?php endforeach; endif;
foreach(q('SELECT * FROM announcements ORDER BY id DESC LIMIT 3') as $a): ?><p><b><?=e($a['title'])?></b><br><span class="muted"><?=e($a['body'])?></span></p><?php endforeach ?></div></div>
<?php if($st): ?><h2>All quizzes</h2><input id="find" placeholder="Search quizzes" aria-label="Search quizzes"><div class="grid"><?php foreach($quizzes as $z): ?><div class="card quiz"><h3><?=e($z['title'])?></h3><p class="muted"><?=e($z['subject'])?>, <?=$z['minutes']?> minutes</p><a class="btn" href="exam.php?quiz=<?=$z['id']?>"><?=$z['submitted_at']?'View result':($z['aid']?'Continue exam':'Start exam')?></a></div><?php endforeach ?></div><?php endif ?>
<div class="card scroll"><h2>Recent activity</h2><table><?php foreach(array_slice(array_reverse($rows),0,10) as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['title'])?></td><td class="<?=$r['pct']>=$r['pass_pct']?'ok':'bad'?>"><?=$r['pct']?>%</td><td><?=e($r['submitted_at'])?></td></tr><?php endforeach ?></table></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
if(window.Chart){Chart.defaults.color='#929DB2';
new Chart(document.getElementById('line'),{type:'line',data:{labels:<?=json_encode(array_keys($months))?>,datasets:[{label:'Score %',data:<?=json_encode(array_values(array_map($avg,$months)))?>,borderColor:'#42A5FF',backgroundColor:'#287bff33',fill:true,tension:.3}]},options:{scales:{y:{min:0,max:100}}}});
new Chart(document.getElementById('ring'),{type:'doughnut',data:{labels:['Passed','Not passed','Not started'],datasets:[{data:<?=json_encode([$passed,$n-$passed,count($todo)])?>,backgroundColor:['#287BFF','#a35cff','#33415f'],borderWidth:0}]},options:{cutout:'72%'}});}
document.getElementById('find')?.addEventListener('input',e=>document.querySelectorAll('.quiz').forEach(d=>d.hidden=!d.textContent.toLowerCase().includes(e.target.value.toLowerCase())));
</script>
<?php bottom();
