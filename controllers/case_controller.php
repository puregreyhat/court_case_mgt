<?php
require '../includes/db_connect.php';
require '../includes/auth_check.php';

/* =========================================================
   1) ADD NEW CASE
========================================================= */
if (isset($_POST['action']) && $_POST['action'] === "add") {

    // Collect form data
    $title      = $conn->real_escape_string($_POST['case_title']);
    $type       = $conn->real_escape_string($_POST['case_type']);
    $pet        = $conn->real_escape_string($_POST['petitioner']);
    $resp       = $conn->real_escape_string($_POST['respondent']);
    $filed      = $conn->real_escape_string($_POST['filed_date']);

    $pet_addr   = $conn->real_escape_string($_POST['petitioner_address'] ?? '');
    $resp_addr  = $conn->real_escape_string($_POST['respondent_address'] ?? '');
    $pet_lawyer = $conn->real_escape_string($_POST['petitioner_lawyer'] ?? '');
    $resp_lawyer= $conn->real_escape_string($_POST['respondent_lawyer'] ?? '');
    $desc       = $conn->real_escape_string($_POST['case_description'] ?? '');
    $priority   = $conn->real_escape_string($_POST['priority'] ?? 'Normal');

    // Insert new case
    $sql = "INSERT INTO cases 
            (case_title, case_type, petitioner, respondent, filed_date,
             petitioner_address, respondent_address, 
             petitioner_lawyer, respondent_lawyer, 
             case_description, priority, status)
            VALUES 
            ('$title', '$type', '$pet', '$resp', '$filed',
             '$pet_addr', '$resp_addr', 
             '$pet_lawyer', '$resp_lawyer', 
             '$desc', '$priority', 'Pending')";

    if ($conn->query($sql)) {
        header("Location: ../view_cases.php?msg=case_added");
        exit;
    } else {
        echo "❌ ERROR ADDING CASE: " . $conn->error;
        exit;
    }
}



/* =========================================================
   2) DELETE CASE
========================================================= */
if (isset($_GET['action']) && $_GET['action'] === "delete") {

    $id = intval($_GET['id']);  // safe cast to number

    // Foreign keys with ON DELETE CASCADE will auto-delete related data
    $sql = "DELETE FROM cases WHERE case_id = $id";

    if ($conn->query($sql)) {
        header("Location: ../view_cases.php?msg=case_deleted");
        exit;
    } else {
        echo "❌ ERROR DELETING CASE: " . $conn->error;
        exit;
    }
}

?>
