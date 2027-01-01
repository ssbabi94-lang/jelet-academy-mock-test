<?php
require __DIR__.'/inc.php';
if(!empty($_SESSION['student_id'])){header('Location: student.php');exit;}
$error='';$msg=isset($_GET['setup'])?'Portal setup complete. Student registration is now open.':'';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=strtolower(trim($_POST['email']??''));$pw=$_POST['password']??'';
 $q=$pdo->prepare('SELECT id,password_hash,status FROM students WHERE email=?');$q->execute([$email]);$s=$q->fetch();
 if($s&&password_verify($pw,$s['password_hash'])){
  if($s['status']==='approved'){session_regenerate_id(true);$_SESSION['student_id']=$s['id'];header('Location: student.php');exit;}
  $error=$s['status']==='pending'?'Waiting for Admin Approval.':'Your registration was rejected. Please contact JELET Academy.';
 }else $error='ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।';
}
page_start('Student Login');?><section class="card"><h2>Student Login</h2><?php if($msg):?><p class="ok"><?=h($msg)?></p><?php endif?><?php if($error):?><p class="err"><?=h($error)?></p><?php endif?><form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><p><button>Login</button></p></form><p>নতুন শিক্ষার্থী? <a href="register.php">Register / Sign Up</a></p><p><a href="forgot.php">Forgot Password?</a></p><p><a href="admin-login.php">Admin Portal</a></p></section><?php page_end();