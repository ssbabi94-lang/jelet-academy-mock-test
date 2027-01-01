<?php
declare(strict_types=1);
session_start();
if (is_file(__DIR__.'/config.php')) { header('Location: student.php'); exit; }
header('Location: setup.php'); exit;
