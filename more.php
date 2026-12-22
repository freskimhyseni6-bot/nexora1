<?php require 'includes/app.php'; $u=user(); $page=($_GET['page']??'')==='certs'?'certs':'leaders';
top($page==='certs'?'Certificates':'Leaderboard',$u);
if($page==='leaders'): ?><h1>Leaderboard</h1><div class="card scroll"><table><tr><th>Rank</th><th>Student</th><th>XP</th><th>Exams</th></tr>
<?php foreach(q('SELECT s.name,ROUND(SUM(a.score/a.total*100)) xp,COUNT(*) n FROM attempts a JOIN users s ON s.id=a.user_id WHERE a.submitted_at IS NOT NULL GROUP BY s.id,s.name ORDER BY xp DESC LIMIT 20')->fetchAll() as $i=>$r): ?><tr><td><?=$i+1?></td><td><?=e($r['name'])?></td><td><?=$r['xp']?></td><td><?=$r['n']?></td></tr><?php endforeach ?></table></div>
<?php else: ?><h1>Certificates</h1><p class="muted">Pass a quiz to earn one. Print with Ctrl+P to save as PDF.</p><style>@media print{aside{display:none}body.in main{margin:0}}</style>
<?php $c=q('SELECT z.title,a.submitted_at,ROUND(a.score/a.total*100) pct FROM attempts a JOIN quizzes z ON z.id=a.quiz_id WHERE a.user_id=? AND a.submitted_at IS NOT NULL AND a.score/a.total*100>=z.pass_pct',[$u['id']])->fetchAll();
foreach($c as $x): ?><div class="card" style="text-align:center;border:3px double #42A5FF"><h2>Certificate of achievement</h2><p class="num"><?=e($u['name'])?></p><p>passed <?=e($x['title'])?> with <?=$x['pct']?>% on <?=e(substr($x['submitted_at'],0,10))?></p><p class="muted">Nexora</p></div><?php endforeach;
if(!$c) echo '<div class="card">No certificates yet.</div>'; endif; bottom();
