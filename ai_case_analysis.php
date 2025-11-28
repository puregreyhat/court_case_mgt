<?php
// ai_case_analysis.php
require 'groq_ai.php';

$text = trim($_POST['text'] ?? '');

if ($text === '') {
    echo "<div class='alert alert-danger'>Please enter case details before analyzing.</div>";
    exit;
}

// Improved + safer legal AI prompt
$prompt = "
You are Legal AI inside a Court Case Management System. 
Your task is to analyze the case description and return a short structured HTML output.

Rules:
- Keep everything concise and professional.
- NO legal advice, NO predictions of case outcome, NO judgment suggestions.
- Provide factual analysis only.
- Output ONLY HTML (no markdown).

Provide the following sections:

<p><strong>1. Summary:</strong> (1–2 sentences summarizing the situation)</p>

<p><strong>2. Severity Level:</strong> Low / Medium / High — based on risk, harm, urgency.</p>

<p><strong>3. Recommended Priority:</strong> Normal / High / Urgent / Critical.</p>

<p><strong>4. Suggested Case Category:</strong> Criminal, Civil, Family, Property, Consumer, Constitutional, Cyber.</p>

<p><strong>5. Key Points:</strong></p>
<ul>
    <li>List 2–4 important facts extracted from the description.</li>
</ul>

Case Description:
--------------------------------
$text
--------------------------------
";

// FIXED GROQ CALL (correct message format)
$ai_response = askGroq([
    ["role" => "user", "content" => $prompt]
]);

// If API error
if (!$ai_response || strpos($ai_response, 'ERROR') !== false) {
    echo "<div class='alert alert-warning'>
            AI analysis is not available. Check your Groq API key.
          </div>";
    exit;
}

// Clean unwanted markdown (AI sometimes returns **text**)
$clean = str_replace(["**", "__"], "", $ai_response);

// Output inside a card
echo "
<div class='card'>
    <div class='card-body'>
        $clean
    </div>
</div>
";
?>
