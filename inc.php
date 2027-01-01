<?php
declare(strict_types=1);
session_start();
if (!is_file(__DIR__.'/config.php')) { header('Location: setup.php'); exit; }
$cfg=require __DIR__.'/config.php';
$pdo=new PDO("mysql:host={$cfg['db_host']};port=3306;dbname={$cfg['db_name']};charset=utf8mb4",$cfg['db_user'],$cfg['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function h($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function student_required():void{if(empty($_SESSION['student_id'])){header('Location: login.php');exit;}}
function admin_required():void{if(empty($_SESSION['is_admin'])){header('Location: admin-login.php');exit;}}
function page_start(string $title):void{echo '<!doctype html><html lang="bn"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).' | JELET Academy</title><style>body{margin:0;background:#f3f5fb;color:#19213a;font:15px system-ui}.head{background:linear-gradient(110deg,#17285d,#6043c5);color:white;padding:20px}.wrap{max-width:950px;margin:22px auto;padding:0 14px}.card{background:white;border:1px solid #e1e5ef;border-radius:14px;padding:18px;margin:14px 0}input,button,select{font:inherit;padding:10px;border-radius:8px}input,select{border:1px solid #ccd2e0;width:100%;box-sizing:border-box}button,.btn{background:#5138b5;color:white;border:0;padding:10px 15px;text-decoration:none;display:inline-block;cursor:pointer}.muted{color:#69728a}.err{color:#a21d34}.ok{color:#13734b}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px}label{display:block;font-weight:650;margin:12px 0 5px}table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:9px;border-bottom:1px solid #e5e8ef}a{color:#4932a7}@media(max-width:600px){.head{padding:16px}}</style><header class="head"><b>JELET ACADEMY</b><div>Mock Test Portal</div></header><main class="wrap">';}
function page_end():void{echo '</main></html>';}
