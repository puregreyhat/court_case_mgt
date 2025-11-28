<?php
require '../includes/db_connect.php';
session_start();
$action = $_POST['action'] ?? '';

if($action === 'allot'){
  $case_id = intval($_POST['case_id']);
  $priority = $_POST['priority'] ?? 'Medium';

  // find judge with least allotments (same specialization not considered here; you can add)
  $res = $conn->query("SELECT judge_id, (SELECT COUNT(*) FROM case_allotment ca WHERE ca.judge_id = j.judge_id) AS loadcount FROM judges j ORDER BY loadcount ASC LIMIT 1");
  if($res && $row = $res->fetch_assoc()){
    $judge_id = intval($row['judge_id']);
    // choose first available courtroom for simplicity
    $court = $conn->query("SELECT courtroom_id FROM courtrooms LIMIT 1")->fetch_assoc()['courtroom_id'] ?? null;
    $stmt = $conn->prepare("INSERT INTO case_allotment (case_id,judge_id,courtroom_id,allotment_date,priority) VALUES (?,?,?,?,?)");
    $today = date('Y-m-d');
    $stmt->bind_param('iiiss',$case_id,$judge_id,$court,$today,$priority);
    $stmt->execute();
  }
  header('Location: allot_case.php'); exit;
}
header('Location: allot_case.php'); exit;
