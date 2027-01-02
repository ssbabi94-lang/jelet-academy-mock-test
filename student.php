<?php
require __DIR__.'/inc.php';student_required();$q=$pdo->prepare('SELECT name,email FROM students WHERE id=? AND status="approved"');$q->execute([$_SESSION['student_id']]);$s=$q->fetch();if(!$s){session_destroy();header('Location: login.php');exit;}
$subjects=['english'=>'ENGLISH MOCK TESTS','mathematics'=>'MATHEMATICS MOCK TESTS','survey'=>'SURVEY ENGINEERING MOCK TESTS'];$subject=$_GET['subject']??'';if(!isset($subjects[$subject]))$subject='';
page_start('Student Dashboard');?>
<div class="card"><h2>Welcome, <?=h($s['name'])?></h2><p class="muted"><?=h($s['email'])?></p><a href="change-password.php">Change Password</a> · <a href="logout.php">Logout</a></div>
<?php if($subject===''):?>
<div class="card"><h2>Choose Mock Test Subject</h2><p class="muted">Select a folder to view its available mock tests.</p><div class="grid">
<?php foreach($subjects as $key=>$label):$st=$pdo->prepare("SELECT COUNT(*) FROM tests WHERE status='published' AND subject=?");$st->execute([$key]);$count=(int)$st->fetchColumn();?>
<a class="card folder" href="student.php?subject=<?=h($key)?>"><div class="ico">📁</div><h3><?=h($label)?></h3><p><?=$count?> published mock test(s)</p></a>
<?php endforeach?></div></div>
<?php else:$st=$pdo->prepare("SELECT t.*,COUNT(q.id) question_count FROM tests t LEFT JOIN questions q ON q.test_id=t.id WHERE t.status='published' AND t.subject=? GROUP BY t.id ORDER BY t.id");$st->execute([$subject]);$tests=$st->fetchAll();?>
<div class="card"><a href="student.php">← All Subject Folders</a><h2><?=h($subjects[$subject])?></h2><?php if(!$tests):?><p>No mock tests published in this folder yet.</p><?php endif?><div class="grid"><?php foreach($tests as $t):?><div class="card"><h3><?=h($t['title'])?></h3><p class="muted"><?=h($t['duration'])?> minutes · <?=h($t['question_count'])?> questions</p><a class="btn" href="exam.php?id=<?=$t['id']?>">Start Mock Test</a></div><?php endforeach?></div></div>
<?php endif?><?php page_end();