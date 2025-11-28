<?php
// groq_ai.php — FINAL FIXED VERSION

function askGroq($messages = [], $model = "llama-3.1-8b-instant", $max_tokens = 400) {

    // Put your REAL API KEY here
    $api_key = "REDACTED_GROQ_KEY";

    // Correct placeholder check
    if (!$api_key || $api_key === "REDACTED_GROQ_KEY") {
        return "ERROR: Missing Groq API key";
    }

    $url = "https://api.groq.com/openai/v1/chat/completions";

    $payload = [
        "model" => $model,
        "messages" => $messages,
        "max_tokens" => $max_tokens,
        "temperature" => 0.2
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer $api_key"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($err) return "ERROR: cURL: $err";
    if ($code !== 200) return "ERROR: HTTP $code: $resp";

    $data = json_decode($resp, true);
    if (!$data) return "ERROR: invalid JSON";

    if (isset($data["choices"][0]["message"]["content"])) {
        return $data["choices"][0]["message"]["content"];
    }

    return "ERROR: AI returned no output";
}
