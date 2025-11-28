<?php
// ai_smart_search.php — V4 FINAL VERSION (Groq Compatible)

require 'includes/db_connect.php';
require 'groq_ai.php';

$q = trim($_GET['q'] ?? '');

if ($q === '') {
    echo "<div class='text-muted'>Please enter a query.</div>";
    exit;
}

$q_l = strtolower($q);

// ------------------------------------------------------
// 1. PREDEFINED SAFE SEARCH HANDLERS
// ------------------------------------------------------

// Pending > 30 days
if (strpos($q_l, 'pending') !== false && (strpos($q_l, '30') !== false || strpos($q_l, '>30') !== false)) {
    $res = $conn->query("
        SELECT case_title, filed_date 
        FROM cases 
        WHERE status='Pending' 
        AND DATEDIFF(CURDATE(), filed_date) > 30 
        LIMIT 50
    ");

    if (!$res || $res->num_rows === 0) {
        echo "<div class='text-muted'>No pending >30 days.</div>";
    } else {
        echo "<ul class='list-group'>";
        while ($r = $res->fetch_assoc()) {
            echo "<li class='list-group-item'>
                    <strong>".htmlspecialchars($r['case_title'])."</strong><br>
                    <small>Filed: {$r['filed_date']}</small>
                  </li>";
        }
        echo "</ul>";
    }
    exit;
}

// High priority cases
if (strpos($q_l, 'priority') !== false && strpos($q_l, 'high') !== false) {
    $res = $conn->query("
        SELECT case_title, filed_date 
        FROM cases 
        WHERE priority='High' 
        ORDER BY filed_date DESC 
        LIMIT 50
    ");

    if (!$res || $res->num_rows === 0) {
        echo "<div class='text-muted'>No high priority cases.</div>";
    } else {
        echo "<ul class='list-group'>";
        while ($r = $res->fetch_assoc()) {
            echo "<li class='list-group-item'>
                    <strong>".htmlspecialchars($r['case_title'])."</strong> 
                    <small>({$r['filed_date']})</small>
                  </li>";
        }
        echo "</ul>";
    }
    exit;
}


// Judge name search
if (preg_match('/judge\s+([a-zA-Z .]+)/i', $q, $m) || 
    preg_match('/\b([A-Z][a-z]+)\s*(judge)?\b/', $q, $m)) {

    $name = trim($m[1]);
    $nameEsc = $conn->real_escape_string($name);

    $res = $conn->query("
        SELECT c.case_title, c.filed_date, c.priority
        FROM cases c
        JOIN case_allotment ca ON c.case_id = ca.case_id
        JOIN judges j ON ca.judge_id = j.judge_id
        WHERE j.name LIKE '%$nameEsc%'
        ORDER BY c.filed_date DESC
        LIMIT 50
    ");

    if ($res && $res->num_rows) {
        echo "<h6>Cases handled by Judge '".htmlspecialchars($name)."'</h6><ul class='list-group'>";
        while ($r = $res->fetch_assoc()) {
            echo "<li class='list-group-item'>
                    <strong>".htmlspecialchars($r['case_title'])."</strong><br>
                    <small>{$r['filed_date']} — {$r['priority']}</small>
                  </li>";
        }
        echo "</ul>";
        exit;
    }
}



// Case type (criminal, civil, family…)
$types = ['criminal','civil','family','property','consumer','constitutional','cyber'];
foreach ($types as $t) {
    if (strpos($q_l, $t) !== false) {
        $tEsc = $conn->real_escape_string(ucfirst($t));
        $res = $conn->query("
            SELECT case_title, filed_date, priority 
            FROM cases 
            WHERE case_type LIKE '%$tEsc%' 
            ORDER BY filed_date DESC 
            LIMIT 50
        ");

        if ($res && $res->num_rows) {
            echo "<h6>".ucfirst($t)." Cases</h6><ul class='list-group'>";
            while ($r = $res->fetch_assoc()) {
                echo "<li class='list-group-item'>
                        <strong>".htmlspecialchars($r['case_title'])."</strong><br>
                        <small>{$r['filed_date']} — {$r['priority']}</small>
                      </li>";
            }
            echo "</ul>";
            exit;
        } else {
            echo "<div class='text-muted'>No {$t} cases found.</div>";
            exit;
        }
    }
}



// ------------------------------------------------------
// 2. DEFAULT → ASK GROQ AI
// ------------------------------------------------------

$prompt = "
You are Legal AI inside a Court Case Management System.
The admin asked: \"$q\".

Your job:
- Understand the intent.
- Suggest the exact action the admin likely wants.
- Provide 1–2 safe SQL SELECT queries that the admin can copy (DO NOT run).
- SQL must always be READ-ONLY.
- Output only clean HTML (<p>, <ul>, <li>, <strong>).

If the request looks like:
- A date search
- A priority search
- A judge workload question
- A case category question
- A missing action
→ Suggest the correct safe SQL query.

Keep answers 3–6 lines max.
";

$ai_response = askGroq([
    ["role" => "user", "content" => $prompt]
]);

if (!$ai_response || strpos($ai_response, 'ERROR') !== false) {
    echo "<div class='alert alert-warning'>
            AI not available. Try:
            <ul>
                <li>criminal cases</li>
                <li>high priority</li>
                <li>pending >30</li>
                <li>judge Sharma</li>
            </ul>
          </div>";
    exit;
}

// Remove unwanted markdown (**bold**)
$clean = str_replace(["**", "__"], "", $ai_response);


// FINAL OUTPUT
echo "<div class='card'><div class='card-body'>{$clean}</div></div>";

?>
