<?php
declare(strict_types=1);
session_start();
if (!is_file(__DIR__.'/config.php')) { header('Location: setup.php'); exit; }
$cfg=require __DIR__.'/config.php';
$pdo=new PDO("mysql:host={$cfg['db_host']};port=3306;dbname={$cfg['db_name']};charset=utf8mb4",$cfg['db_user'],$cfg['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
// Backward-compatible subject folder migration.
$sc=$pdo->query("SHOW COLUMNS FROM tests LIKE 'subject'")->fetch();if(!$sc){$pdo->exec("ALTER TABLE tests ADD COLUMN subject VARCHAR(32) NOT NULL DEFAULT 'english'");$pdo->exec("UPDATE tests SET subject=CASE WHEN LOWER(title) LIKE '%math%' OR LOWER(title) LIKE '%arithmetic%' OR LOWER(title) LIKE '%algebra%' THEN 'mathematics' WHEN LOWER(title) LIKE '%survey%' THEN 'survey' ELSE 'english' END");}
// Backward-compatible optional fields for scorecards and question explanations.
$qc=$pdo->query("SHOW COLUMNS FROM questions LIKE 'explanation'")->fetch();if(!$qc)$pdo->exec("ALTER TABLE questions ADD COLUMN explanation TEXT NULL DEFAULT NULL");
$ac=$pdo->query("SHOW COLUMNS FROM attempts LIKE 'time_taken_seconds'")->fetch();if(!$ac)$pdo->exec("ALTER TABLE attempts ADD COLUMN time_taken_seconds INT UNSIGNED NULL DEFAULT NULL");
function h($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function question_html($v):string{
 $s=(string)$v;
 $parts=preg_split('/(<\\s*\\/?\\s*u\\b[^>]*>)/i',$s,-1,PREG_SPLIT_DELIM_CAPTURE);
 if($parts===false)return h($s);
 $out='';
 foreach($parts as $part){
  if(preg_match('/^<\\s*u\\b[^>]*>$/i',$part))$out.='<u>';
  elseif(preg_match('/^<\\s*\\/\\s*u\\s*>$/i',$part))$out.='</u>';
  else $out.=h($part);
 }
 return $out;
}
function student_required():void{if(empty($_SESSION['student_id'])){header('Location: login.php');exit;}}
function admin_required():void{if(empty($_SESSION['is_admin'])){header('Location: admin-login.php');exit;}}
function page_start(string $title):void{$home=!empty($_SESSION['is_admin'])?'admin.php':(!empty($_SESSION['student_id'])?'student.php':'login.php');echo '<!doctype html><html lang="bn"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).' | JELET Academy</title><style>body{margin:0;background:#f3f5fb;color:#19213a;font:15px system-ui}.head{background:linear-gradient(110deg,#17285d,#6043c5);color:white;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}.brand{line-height:1.45}.home-btn{background:#fff;color:#283477;border:1px solid rgba(255,255,255,.7);border-radius:8px;padding:8px 14px;text-decoration:none;font-weight:700;white-space:nowrap}.wrap{max-width:950px;margin:22px auto;padding:0 14px}.card{background:white;border:1px solid #e1e5ef;border-radius:14px;padding:18px;margin:14px 0}input,button,select{font:inherit;padding:10px;border-radius:8px}input,select{border:1px solid #ccd2e0;width:100%;box-sizing:border-box}button,.btn{background:#5138b5;color:white;border:0;padding:10px 15px;text-decoration:none;display:inline-block;cursor:pointer}.muted{color:#69728a}.err{color:#a21d34}.ok{color:#13734b}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px}.folder{display:block;text-decoration:none;color:#19213a;min-height:100px}.folder .ico{font-size:34px}.folder h3{margin:7px 0}.folder p{margin:0;color:#69728a}label{display:block;font-weight:650;margin:12px 0 5px}table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:9px;border-bottom:1px solid #e5e8ef}a{color:#4932a7}@media(max-width:600px){.head{padding:13px 15px}}</style><header class="head"><div class="brand"><b>JELET ACADEMY</b><div>Mock Test Portal</div></div><a class="home-btn" href="'.h($home).'">⌂ Home</a></header><main class="wrap">';}
function page_end():void{echo '</main></html>';}
