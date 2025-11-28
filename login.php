<?php
// login.php
session_start();
require 'includes/db_connect.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $u = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';

  // Try to authenticate against admin table (if exists)
  $stmt = $conn->prepare("SELECT admin_id, password FROM admin WHERE username = ?");
  $stmt->bind_param('s',$u);
  $stmt->execute();
  $res = $stmt->get_result();
  if($res && $row = $res->fetch_assoc()){
    // password may be hashed with MD5 earlier in your sql file; support both
    $dbpass = $row['password'];
    $ok = false;
    if(password_verify($p, $dbpass)) $ok = true;
    if(!$ok && md5($p) === $dbpass) $ok = true;
    if($ok){
      $_SESSION['admin_logged'] = true;
      $_SESSION['admin_id'] = $row['admin_id'];
      header('Location: dashboard.php'); exit;
    }
  }

  // fallback demo
  if($u === 'admin' && $p === 'admin123'){
    $_SESSION['admin_logged'] = true;
    $_SESSION['admin_id'] = 0;
    header('Location: dashboard.php'); exit;
  }

  // invalid
  $_SESSION['login_error'] = 'Invalid credentials';
  header('Location: index.php'); exit;
}
header('Location: index.php'); exit;
