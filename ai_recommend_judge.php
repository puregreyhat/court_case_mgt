<?php
// ai_recommend_judge.php — FINAL V4 VERSION
require 'includes/db_connect.php';
require 'groq_ai.php';

$type = trim($_GET['type'] ?? '');
$desc = trim($_GET['desc'] ?? '');

if ($type == '') {
    echo "<div class='alert alert-danger'>Please provide case type.</div>";
    exit;
}

$typeEsc = $conn->real_escape_string($type);

// 1. Get judge with matching specialization (best match first)
$q = $conn->query("
    SELECT 
        j.judge_id, 
        j.name, 
        j.specialization,
        (SELECT COUNT(*) FROM case_allotment ca WHERE ca.judge_id = j.judge_id) AS load_count,
        j.experience
    FROM judges j
    WHERE j.specialization LIKE '%$typeEsc%' 
      AND j.status = 'Active'
    ORDER BY load_count ASC, j.experience DESC
    LIMIT 1
");

if ($q && $q->num_rows > 0) {
    $j = $q->fetch_assoc();
} else {
    // 2. Fallback → judge with least workload
    $q2 = $conn->query("
        SELECT 
            j.judge_id,
            j.name,
            j.specialization,
            (SELECT COUNT(*) FROM case_allotment ca WHERE ca.judge_id = j.judge_id) AS load_count,
            j.experience
        FROM judges j
        WHERE j.status = 'Active'
        ORDER BY load_count ASC
        LIMIT 1
    ");

    if ($q2 && $q2->num_rows > 0) {
        $j = $q2->fetch_assoc();
    } else {
        echo "<div class='alert alert-warning'>No judges found in the system.</div>";
        exit;
    }
}

// -------------------------------
// BUILD HTML (DB recommendation)
// -------------------------------
$html = "<div class='card'><div class='card-body'>";
$html .= "<h5>Recommended Judge: <strong>" . htmlspecialchars($j['name']) . "</strong></h5>";

$html .= "<p>
            <strong>Specialization:</strong> " . htmlspecialchars($j['specialization']) . "<br>
            <strong>Current Assigned Cases:</strong> " . intval($j['load_count']) . "<br>
        </p>";

if (!empty($desc)) {
    $html .= "<p><small><strong>Case Note:</strong> " . htmlspecialchars($desc) . "</small></p>";
}

// -------------------------------
// Groq AI Explanation
// -------------------------------
$prompt = "
You are Legal AI assisting a Court Case Management System.

Task:
Explain in 2–4 sentences why the selected judge is appropriate for the given case.

Rules:
- Be professional, concise, and neutral.
- Base your explanation ONLY on the data provided.
- Do NOT make up judge history or case history.
- Do NOT predict outcomes or give legal advice.
- Output plain text (no HTML).

Data:
Case Type: $type
Case Note: $desc
Judge Selected: {$j['name']}
Specialization: {$j['specialization']}
Assigned Cases: {$j['load_count']}
Experience: {$j['experience']} years
";

$aiResponse = askGroq([
    ["role" => "user", "content" => $prompt]
]);

if (!$aiResponse || strpos($aiResponse, "ERROR") !== false) {
    $html .= "<div class='alert alert-info mt-3'>AI explanation unavailable. Showing database-based recommendation only.</div>";
} else {
    $clean = nl2br(htmlspecialchars($aiResponse));
    $html .= "<hr><div><strong>AI Explanation:</strong><div class='mt-2'>$clean</div></div>";
}

$html .= "</div></div>";

echo $html;
?>
