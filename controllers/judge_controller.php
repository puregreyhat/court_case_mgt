<?php
require '../includes/db_connect.php';
session_start();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
if($action === 'add'){
  $name = $_POST['name'] ?? '';
  $spec = $_POST['specialization'] ?? '';
  $exp = intval($_POST['experience'] ?? 0);
  $phone = $_POST['phone'] ?? '';

  $stmt = $conn->prepare("INSERT INTO judges (name,specialization,experience,phone) VALUES (?,?,?,?)");
  $stmt->bind_param('ssis',$name,$spec,$exp,$phone);
  $stmt->execute();
  header('Location: ../view_judges.php');
  exit;
}

if($action === 'delete' && isset($_GET['id'])){
  $id = intval($_GET['id']);
  $stmt = $conn->prepare("DELETE FROM judges WHERE judge_id = ?");
  $stmt->bind_param('i',$id); $stmt->execute();
  header('Location: ../view_judges.php'); exit;
}
header('Location: ../view_judges.php'); exit;
