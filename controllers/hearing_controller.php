<?php
require '../includes/db_connect.php';
require '../includes/auth_check.php';
session_start();

// GET or POST action
$action = $_POST['action'] ?? ($_GET['action'] ?? '');


/* =========================================================
   ADD NEW HEARING
========================================================= */
if ($action === 'add') {

    $case_id      = intval($_POST['case_id']);
    $judge_id     = intval($_POST['judge_id']);
    $courtroom_id = intval($_POST['courtroom_id']);
    $hd           = $_POST['hearing_date'];
    $notes        = $_POST['notes'];

    // Prevent double booking → Same judge, same date
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS c 
        FROM hearings 
        WHERE judge_id = ? 
          AND hearing_date = ?
    ");
    $stmt->bind_param('is', $judge_id, $hd);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res['c'] > 0) {
        $_SESSION['error'] = "Judge already has a hearing on this date!";
        header('Location: ../add_hearing.php');
        exit;
    }

    // Insert hearing
    $ins = $conn->prepare("
        INSERT INTO hearings (case_id, judge_id, courtroom_id, hearing_date, notes)
        VALUES (?, ?, ?, ?, ?)
    ");
    $ins->bind_param('iiiss', $case_id, $judge_id, $courtroom_id, $hd, $notes);
    $ins->execute();

    // Optional: update case status
    $u = $conn->prepare("UPDATE cases SET status='In Progress' WHERE case_id=?");
    $u->bind_param('i', $case_id);
    $u->execute();

    // CORRECT REDIRECT (file is OUTSIDE controllers folder!)
    header('Location: ../view_hearings.php?msg=added');
    exit;
}



/* =========================================================
   DELETE HEARING
========================================================= */
if ($action === 'delete') {

    $id = intval($_GET['id']);

    $del = $conn->prepare("DELETE FROM hearings WHERE hearing_id = ?");
    $del->bind_param('i', $id);

    if ($del->execute()) {
        header("Location: ../view_hearings.php?msg=deleted");
        exit;
    } else {
        echo "❌ ERROR DELETING HEARING: " . $conn->error;
        exit;
    }
}



// If no valid action → go back
header('Location: ../add_hearing.php');
exit;
?>
