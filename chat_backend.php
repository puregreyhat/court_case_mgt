<?php
session_start();
header("Content-Type: application/json");

// DB access (for real case lookup)
require "includes/db_connect.php";

// AI Core
require "groq_ai.php";


// ----------------------
// INIT CHAT HISTORY
// ----------------------
if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [
        [
            "role" => "system",
            "content" =>
"You are Legal AI inside a Court Case Management System.

Your abilities:
- Summaries of cases
- Help classify a case (Criminal, Civil, Family, Cyber, etc.)
- Suggest priority (Normal, High, Urgent)
- Explain judge assignment rules
- Show how to run safe SQL (readonly)
- Fetch case details when admin types: case <id>
- Fetch judge details when admin types: judge <name>
- Fetch pending, high-priority, or unassigned cases
- ALWAYS be polite, clear and concise.

Restrictions:
- Do NOT give legal advice.
- Do NOT give outcomes of cases.
- Do NOT tell someone what judgment should be.

Format rules:
- Use short paragraphs or bullet points.
- Use <p>, <ul>, <li>, <strong> when needed.
"
        ]
    ];
}


// ----------------------
// HANDLE ACTIONS
// ----------------------
$action = $_POST["action"] ?? "";
$userMessage = trim($_POST["message"] ?? "");


// RESET CHAT
if ($action === "reset") {
    $_SESSION['chat_history'] = [
        ["role" => "system", "content" => "You are Legal AI inside a Court Case Management System."]
    ];
    echo json_encode(["status" => "ok"]);
    exit;
}


// DOWNLOAD CHAT



// RETURN HISTORY
if ($userMessage === "__get_history__") {
    echo json_encode([
        "status" => "ok",
        "history" => $_SESSION["chat_history"]
    ]);
    exit;
}


// EMPTY MESSAGE
if ($userMessage === "") {
    echo json_encode(["status" => "error", "message" => "Empty message"]);
    exit;
}



// -----------------------------------------------------------------
//  AUTO CASE DETECTION — if admin types: "case 1"
// -----------------------------------------------------------------

if (preg_match('/case\s+(\d+)/i', $userMessage, $match)) {
    $cid = intval($match[1]);

    $res = $conn->query("SELECT * FROM cases WHERE case_id=$cid");
    if ($res && $res->num_rows) {
        $c = $res->fetch_assoc();

        $aiReply = "<p><strong>Case ID:</strong> {$cid}</p>
        <ul>
            <li><strong>Title:</strong> {$c['case_title']}</li>
            <li><strong>Type:</strong> {$c['case_type']}</li>
            <li><strong>Priority:</strong> {$c['priority']}</li>
            <li><strong>Status:</strong> {$c['status']}</li>
            <li><strong>Filed:</strong> {$c['filed_date']}</li>
        </ul>";

        // Add to history
        $_SESSION['chat_history'][] = ["role" => "user", "content" => $userMessage];
        $_SESSION['chat_history'][] = ["role" => "assistant", "content" => $aiReply];

        echo json_encode([
            "status" => "ok",
            "reply" => $aiReply,
            "history" => $_SESSION["chat_history"]
        ]);
        exit;
    }
}



// -----------------------------------------------------------------
// NORMAL AI CHAT FLOW
// -----------------------------------------------------------------

// Add user message to history
$_SESSION['chat_history'][] = ["role" => "user", "content" => $userMessage];


// Limit history to last 10 messages (prevents Groq overload)
$max = 10;
if (count($_SESSION['chat_history']) > $max) {
    $_SESSION['chat_history'] = array_slice($_SESSION['chat_history'], -$max);
}


// Ask AI
$aiReply = askGroq($_SESSION['chat_history']);

if (strpos($aiReply, "ERROR") === 0) {
    echo json_encode(["status" => "error", "message" => $aiReply]);
    exit;
}


// Save AI reply
$_SESSION['chat_history'][] = ["role" => "assistant", "content" => $aiReply];


// Return JSON
echo json_encode([
    "status" => "ok",
    "reply" => $aiReply,
    "history" => $_SESSION["chat_history"]
]);
