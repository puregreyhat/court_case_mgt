<?php
require 'includes/db_connect.php';

header("Content-Type: text/html");

// RECOMMEND JUDGE BASED ON CASE TYPE
if(isset($_GET['recommend'])){

    $caseType = $conn->real_escape_string($_GET['recommend']);

    // PICK JUDGE BASED ON: SAME SPECIALIZATION + LOWEST WORKLOAD
    $sql = "
        SELECT j.judge_id, j.name, j.specialization, j.experience,
               COUNT(ca.case_id) AS total_cases
        FROM judges j
        LEFT JOIN case_allotment ca ON j.judge_id = ca.judge_id
        WHERE j.specialization LIKE '%$caseType%'
        GROUP BY j.judge_id
        ORDER BY total_cases ASC, j.experience DESC
        LIMIT 1
    ";

    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $j = $res->fetch_assoc();

        echo "
        <div class='card-custom p-3'>
            <h5 class='fw-bold' style='color:#6c63ff;'>Recommended Judge</h5>
            <p><strong>Name:</strong> {$j['name']}</p>
            <p><strong>Specialization:</strong> {$j['specialization']}</p>
            <p><strong>Experience:</strong> {$j['experience']} years</p>
            <p><strong>Current Workload:</strong> {$j['total_cases']} cases</p>
        </div>";
    } else {
        echo "<div class='text-danger'>No suitable judge found.</div>";
    }

    exit;
}


// BASIC STATS (USED BY AI SEARCH)
if(isset($_GET['type'])){
    $t = $_GET['type'];

    if($t == "cases"){
        $q = $conn->query("SELECT COUNT(*) AS c FROM cases")->fetch_assoc();
        echo "<h3>Total Cases: {$q['c']}</h3>"; exit;
    }
    if($t == "judges"){
        $q = $conn->query("SELECT COUNT(*) AS c FROM judges")->fetch_assoc();
        echo "<h3>Total Judges: {$q['c']}</h3>"; exit;
    }
    if($t == "hearings"){
        $q = $conn->query("SELECT COUNT(*) AS c FROM hearings WHERE hearing_date >= CURDATE()")->fetch_assoc();
        echo "<h3>Upcoming Hearings: {$q['c']}</h3>"; exit;
    }
}

echo "Invalid Request";
?>
