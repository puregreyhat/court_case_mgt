<?php 
require 'includes/auth_check.php'; 
require 'includes/db_connect.php'; 
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>File New Case</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

/* =======================================
   PAGE THEME — GLASS + LAVENDER
======================================= */
body {
  background: linear-gradient(180deg, #eef2ff, #f8f9ff);
  font-family: "Inter", sans-serif;
  color: #4b4b4b;
}

.main { padding: 90px 35px; }

.page-title {
  font-size: 32px;
  color: #6c63ff;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 10px;
  text-shadow: 0 0 10px rgba(108,99,255,0.25);
}

/* GLASS CARD */
.card-custom {
  background: rgba(255,255,255,0.6);
  backdrop-filter: blur(20px);
  border-radius: 18px;
  padding: 22px;
  border: 1px solid rgba(255,255,255,0.4);
  box-shadow: 0 8px 24px rgba(176,176,255,0.25);
  transition: 0.3s;
}

.card-custom:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 40px rgba(150,150,255,0.32);
}

.section-title {
  color: #6c63ff;
  margin-top: 40px;
  margin-bottom: 15px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
}

/* =======================
   CHATBOT STYLES
======================= */
#chatbotIcon {
  position: fixed;
  bottom: 25px;
  right: 25px;
  background: #6c63ff;
  color: white;
  padding: 15px;
  border-radius: 50%;
  cursor: pointer;
  font-size: 22px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

#chatWindow {
  display: none;
  position: fixed;
  bottom: 80px;
  right: 20px;
  width: 290px;
  height: 380px;
  background: white;
  border-radius: 12px;
  padding: 12px;
  border: 1px solid #ddd;
  box-shadow: 0 4px 18px rgba(0,0,0,0.18);
}

#chatLog {
  height: 290px;
  overflow-y: auto;
  padding: 5px;
}

</style>
</head>

<body>

<div class="app">

<?php include 'partials/sidebar.php'; ?>

<div class="main">

<h1 class="page-title fw-bold"><i class="fa-solid fa-file-circle-plus"></i> File New Case</h1>

<div class="form-card">

<form action="controllers/case_controller.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="action" value="add">

<!-- HEADER -->
<div class="header-box mb-4">
  <h4 class="fw-bold m-0" style="color:#6c63ff;">Case Information</h4>
  <p class="small text-muted m-0">Enter details accurately for official processing.</p>
</div>

<!-- CASE TITLE -->
<label class="form-label fw-semibold">Case Title</label>
<input name="case_title" class="form-control input-modern mb-3" required>

<!-- CASE TYPE + PRIORITY -->
<div class="row">
<div class="col-md-6">
<label class="form-label fw-semibold">Case Type</label>
<select name="case_type" class="form-control mb-3" required>
  <option disabled selected>Choose Case Type</option>
  <option>Criminal</option>
  <option>Civil</option>
  <option>Family</option>
  <option>Property</option>
  <option>Constitutional</option>
  <option>Consumer</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Priority Level</label>
<select name="priority" class="form-control mb-3">
  <option>Normal</option>
  <option>High</option>
  <option>Urgent</option>
</select>
</div>
</div>

<!-- PARTIES -->
<h5 class="section-title"><i class="fa-solid fa-user"></i> Parties Involved</h5>

<div class="row">
<div class="col-md-6">
<label class="form-label fw-semibold">Petitioner Name</label>
<input name="petitioner" class="form-control mb-3" required>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Respondent Name</label>
<input name="respondent" class="form-control mb-3" required>
</div>
</div>

<div class="row">
<div class="col-md-6">
<label class="form-label fw-semibold">Petitioner Address</label>
<textarea name="petitioner_address" class="form-control mb-3" rows="2"></textarea>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Respondent Address</label>
<textarea name="respondent_address" class="form-control mb-3" rows="2"></textarea>
</div>
</div>

<!-- LAWYERS -->
<h5 class="section-title"><i class="fa-solid fa-scale-balanced"></i> Lawyer Information</h5>

<div class="row">
<div class="col-md-6">
<label class="form-label fw-semibold">Petitioner Lawyer</label>
<input name="petitioner_lawyer" class="form-control mb-3">
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Respondent Lawyer</label>
<input name="respondent_lawyer" class="form-control mb-3">
</div>
</div>

<!-- CASE DESCRIPTION -->
<label class="form-label fw-semibold">Case Description / Summary</label>
<textarea name="case_description" class="form-control mb-3" rows="4"></textarea>

<!-- DATE -->
<label class="form-label fw-semibold">Filed Date</label>
<input name="filed_date" type="date" class="form-control mb-3" required>

<!-- AI ANALYSIS TEXTBOX -->
<label class="form-label fw-semibold">Detailed Case Statement (AI Analysis)</label>
<textarea id="case_details" name="case_details" class="form-control mb-3"
onkeyup="analyzeCase()" placeholder="Enter detailed case information"></textarea>

<p><strong>AI Sentiment:</strong> <span id="sentimentResult">-</span></p>
<p><strong>AI Severity:</strong> <span id="severityResult">-</span></p>

<!-- SUBMIT -->
<div class="text-end mt-4">
<button class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit Case</button>
</div>

</form>

</div>
</div>
</div>

<!-- ===========================
     AI SCRIPTS
=========================== -->
<script>
function analyzeCase() {
    let text = document.getElementById("case_details").value.toLowerCase();

    // Sentiment detection
    let negative = ["threat","kill","harass","violence","abuse","fraud","attack"];
    let positive = ["help","request","support"];
    let sentiment = "Neutral";

    if (negative.some(w => text.includes(w))) sentiment = "Negative / Distress";
    else if (positive.some(w => text.includes(w))) sentiment = "Positive";

    // Severity analysis
    let high = ["murder","rape","violence","attack","threat","domestic"];
    let medium = ["fraud","property","accident","loan"];
    let severity = "Low";

    if (high.some(w => text.includes(w))) severity = "High";
    else if (medium.some(w => text.includes(w))) severity = "Medium";

    document.getElementById("sentimentResult").innerText = sentiment;
    document.getElementById("severityResult").innerText = severity;
}
</script>

<!-- ===========================
     CHATBOT
=========================== -->
<div id="chatbotIcon" onclick="toggleChatbot()">💬</div>

<div id="chatWindow">
  <div id="chatLog"></div>
  <input id="userInput" class="form-control" placeholder="Ask something..."
         onkeyup="if(event.key==='Enter') chatbotReply()">
</div>

<script>
function toggleChatbot() {
  let bot = document.getElementById("chatWindow");
  bot.style.display = bot.style.display === "none" ? "block" : "none";
}

function chatbotReply() {
  let q = document.getElementById("userInput").value.toLowerCase();
  let ans = "";

  if (q.includes("file a case")) ans = "To file a case, fill all fields and submit the form.";
  else if (q.includes("documents")) ans = "You need ID proof, complaint details, and evidence.";
  else if (q.includes("judge")) ans = "Judges are allotted based on case type & workload.";
  else if (q.includes("status")) ans = "Go to Track Case page and enter your Case ID.";
  else ans = "I can answer basic court-related queries only.";

  document.getElementById("chatLog").innerHTML += "<p><b>You:</b> "+q+"</p>";
  document.getElementById("chatLog").innerHTML += "<p><b>Bot:</b> "+ans+"</p>";

  document.getElementById("userInput").value = "";
}
</script>

</body>
</html>
