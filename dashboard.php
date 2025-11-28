<?php
require 'includes/auth_check.php';
require 'includes/db_connect.php';
?>
<!doctype html>
<html lang="en">

<head>
<meta charset="utf-8">
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* ==========================================================
   PREMIUM UI V4 — HYBRID PRO (GLASS + DARK MODE)
   ========================================================== */

:root {
    --primary: #6c63ff;
    --secondary: #4dabff;
    --success: #54d46d;
    --warning: #ffd85a;
    --danger: #ff6b6b;

    --glass: rgba(255, 255, 255, 0.5);
    --glass-dark: rgba(25, 25, 40, 0.55);

    --text: #2f2f2f;
    --text-dark: #e5e5e5;
}

/* ---------------- BODY + TRANSITIONS ---------------- */
body {
    background: radial-gradient(circle at top, #ebeaff, #f5f6ff);
    font-family: "Inter", sans-serif;
    transition: 0.35s;
}

body.dark {
    background: #0f1522 !important;
    color: var(--text-dark);
}

/* ---------------- DARK MODE SWITCH ---------------- */
.dark-toggle {
    position: fixed;
    top: 22px; right: 25px;
    background: white;
    padding: 8px 15px;
    border-radius: 25px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 18px rgba(0,0,0,0.2);
    z-index: 3000;
}
body.dark .dark-toggle {
    background: #1d2636;
    color: white;
}

/* ---------------- MAIN LAYOUT ---------------- */
.main {
    padding: 90px 40px;
    transition: 0.35s;
}

.page-title {
    font-size: 36px;
    font-weight: 800;
    background: linear-gradient(90deg, #6c63ff, #4dabff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 28px;
}

/* ---------------- SIDEBAR UPGRADE ---------------- */
.sidebar {
    box-shadow: 0 0 25px rgba(70, 70, 255, 0.2);
}
.sidebar a:hover {
    background: rgba(100,100,255,0.15) !important;
    transition: 0.25s;
}
.sidebar .active {
    background: rgba(100,100,255,0.25) !important;
    color: #fff !important;
    border-left: 5px solid #6c63ff;
}

/* ---------------- CARDS ---------------- */
.card-custom {
    background: var(--glass);
    backdrop-filter: blur(25px) saturate(180%);
    border-radius: 20px;
    padding: 24px;
    border: 1px solid rgba(255,255,255,0.5);
    box-shadow: 0 8px 32px rgba(90,90,255,0.18);
    transition: 0.25s ease;
}
.card-custom:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 45px rgba(90,90,255,0.25);
}

body.dark .card-custom {
    background: var(--glass-dark);
    border: 1px solid rgba(255,255,255,0.1);
}

/* ---------------- SECTION TITLES ---------------- */
.section-heading {
    font-size: 22px;
    font-weight: 700;
    color: #6c63ff;
    margin-top: 40px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* ---------------- AI CARDS ---------------- */
.ai-card {
    background: rgba(255,255,255,0.55);
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 25px;
    backdrop-filter: blur(20px);
    box-shadow: 0 5px 25px rgba(80,80,255,0.2);
    transition: 0.25s ease;
}
.ai-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 32px rgba(70,70,255,0.3);
}
body.dark .ai-card {
    background: var(--glass-dark);
}

/* ---------------- CHATBOT BUTTON ---------------- */
.chatbot-btn {
    position: fixed;
    right: 32px; bottom: 32px;
    width: 65px; height: 65px;
    background: linear-gradient(135deg, #6c63ff, #4dabff);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 27px;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    transition: 0.25s;
    z-index: 3000;
}
.chatbot-btn:hover {
    transform: scale(1.08) translateY(-3px);
}

/* ---------------- CHATBOT WINDOW ---------------- */
#chatWindow {
    position: fixed;
    right: 25px;
    bottom: 110px;
    width: 350px;
    max-height: 500px;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(18px);
    box-shadow: 0 6px 28px rgba(0,0,0,0.25);
    border-radius: 18px;
    padding: 18px;
    display: none;
    flex-direction: column;
    z-index: 3000;
}
body.dark #chatWindow {
    background: rgba(20,20,30,0.95);
}

</style>
</head>


<body>

<button class="dark-toggle" onclick="toggleDark()">🌓 Mode</button>

<?php include 'partials/sidebar.php'; ?>

<div class="main">

<h1 class="page-title"><i class="fa-solid fa-gauge-high"></i> Dashboard</h1>

<!-- =====================================================
     TOP STATS
===================================================== -->
<div class="row g-4">

<?php
$total_cases = $conn->query("SELECT COUNT(*) AS c FROM cases")->fetch_assoc()['c'];
$total_judges = $conn->query("SELECT COUNT(*) AS c FROM judges")->fetch_assoc()['c'];
$upcoming_hearings = $conn->query("SELECT COUNT(*) AS c FROM hearings WHERE hearing_date>=CURDATE()")->fetch_assoc()['c'];
?>

<div class="col-lg-4">
  <div class="card-custom text-center">
    <p class="text-muted mb-1">Total Cases</p>
    <h2 class="fw-bold" style="color:#4dabff;"><?= $total_cases ?></h2>
  </div>
</div>

<div class="col-lg-4">
  <div class="card-custom text-center">
    <p class="text-muted mb-1">Total Judges</p>
    <h2 class="fw-bold" style="color:#54d46d;"><?= $total_judges ?></h2>
  </div>
</div>

<div class="col-lg-4">
  <div class="card-custom text-center">
    <p class="text-muted mb-1">Upcoming Hearings</p>
    <h2 class="fw-bold" style="color:#ffd85a;"><?= $upcoming_hearings ?></h2>
  </div>
</div>

</div>




<!-- =====================================================
     CASE CHART
===================================================== -->
<h4 class="section-heading"><i class="fa-solid fa-chart-pie"></i> Case Statistics</h4>

<div class="row g-4">
<div class="col-md-6">
  <div class="card-custom">
    <h6 class="fw-bold mb-3" style="color:#6c63ff">Case Type Distribution</h6>
    <canvas id="caseTypeChart" height="200"></canvas>
  </div>
</div>
</div>


<?php include 'ai_chat_widget.php'; ?>


<!-- =====================================================
     RECENT ACTIVITY
===================================================== -->
<h4 class="section-heading"><i class="fa-solid fa-clock-rotate-left"></i> Recent Activity</h4>

<div class="card-custom">
<ul class="list-group list-group-flush">

<?php
$res=$conn->query("
SELECT c.case_title, j.name, ca.allotment_date 
FROM case_allotment ca 
JOIN cases c ON ca.case_id=c.case_id 
JOIN judges j ON ca.judge_id=j.judge_id
ORDER BY ca.allotment_date DESC LIMIT 5
");
if($res->num_rows){
while($r=$res->fetch_assoc()){
echo "
<li class='list-group-item'>
<i class='fa-solid fa-circle-dot me-2' style='color:#ffd85a'></i>
<strong>{$r['case_title']}</strong>
<span class='text-muted'> → {$r['name']} on {$r['allotment_date']}</span>
</li>";
}
}else{
echo "<li class='list-group-item text-muted'>No recent activity</li>";
}
?>

</ul>
</div>




<!-- =====================================================
     AI SECTION
===================================================== -->
<h4 class="section-heading"><i class="fa-solid fa-brain"></i> AI Assistance</h4>

<!-- SMART SEARCH -->
<div class="ai-card">
<h6><i class="fa-solid fa-magnifying-glass"></i> Smart AI Search</h6>
<input id="aiQuery" class="form-control mt-2" placeholder="Try: 'pending >30', 'high priority', 'judge Sharma'">
<button class="btn btn-primary mt-3" onclick="runAiQuery()">Search</button>
<div id="aiQueryResult" class="mt-3 text-muted">AI will interpret your request.</div>
</div>

<!-- JUDGE RECOMMENDATION -->
<div class="ai-card">
<h6><i class="fa-solid fa-user-tie"></i> Recommend Judge</h6>
<select id="aiCaseType" class="form-control mt-2">
  <option value="">Select case type</option>
  <option>Criminal</option><option>Civil</option><option>Family</option>
  <option>Property</option><option>Consumer</option>
  <option>Constitutional</option><option>Cyber</option>
</select>
<input id="aiCaseNote" class="form-control mt-2" placeholder="Optional note">
<button class="btn btn-success mt-3" onclick="recommendJudge()">Recommend</button>
<div id="aiRecResult" class="mt-3"></div>
</div>

<!-- CASE ANALYSIS -->
<div class="ai-card">
<h6><i class="fa-solid fa-file-lines"></i> Case Analysis</h6>
<textarea id="aiCaseText" class="form-control mt-2" rows="4" placeholder="Paste case description"></textarea>
<button class="btn btn-warning mt-3" onclick="analyzeCase()">Analyze</button>
<div id="aiCaseResult" class="mt-3"></div>
</div>


</div> <!-- MAIN END -->




<!-- =====================================================
     CHATBOT WINDOW
===================================================== -->

<div id="chatWindow">
  <h5><i class="fa-solid fa-robot"></i> Legal Chatbot</h5>
  <p class="text-muted">This is a placeholder. I can build a full AI chat UI.</p>
</div>

<div class="chatbot-btn" onclick="toggleChat()">
  <i class="fa-solid fa-comment"></i>
</div>




<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>
/* ---------------- DARK MODE ---------------- */
function toggleDark(){
 document.body.classList.toggle("dark");
 localStorage.setItem("darkMode", document.body.classList.contains("dark"));
}

if(localStorage.getItem("darkMode") === "true"){
 document.body.classList.add("dark");
}

/* ---------------- CHATBOT ---------------- */
function toggleChat(){
 const c = document.getElementById('chatWindow');
 c.style.display = (c.style.display === "flex") ? "none" : "flex";
}

/* ---------------- CASE CHART ---------------- */
const caseTypeData = 
<?php
$res=$conn->query("SELECT case_type,COUNT(*) AS c FROM cases GROUP BY case_type");
$arr=[];
while($r=$res->fetch_assoc()) $arr[]=$r;
echo json_encode($arr);
?>;

new Chart(caseTypeChart,{
  type:"doughnut",
  data:{
    labels:caseTypeData.map(x=>x.case_type),
    datasets:[{
      data:caseTypeData.map(x=>x.c),
      backgroundColor:["#6c63ff","#4dabff","#54d46d","#ffd85a","#ff6b6b"]
    }]
  }
});

/* ---------------- AI FUNCTIONS ---------------- */
function runAiQuery(){
 const q=aiQuery.value.trim();
 if(!q) return alert("Type a query");
 aiQueryResult.innerHTML="Thinking...";
 fetch("ai_smart_search.php?q="+encodeURIComponent(q))
 .then(r=>r.text()).then(t=>aiQueryResult.innerHTML=t);
}

function recommendJudge(){
 const type=aiCaseType.value;
 if(!type) return alert("Select type");
 aiRecResult.innerHTML="Finding best judge...";
 fetch("ai_recommend_judge.php?type="+encodeURIComponent(type)+"&desc="+encodeURIComponent(aiCaseNote.value))
 .then(r=>r.text()).then(t=>aiRecResult.innerHTML=t);
}

function analyzeCase(){
 const txt=aiCaseText.value.trim();
 if(!txt) return alert("Paste case");
 aiCaseResult.innerHTML="Analyzing...";
 fetch("ai_case_analysis.php",{method:"POST",headers:{'Content-Type':'application/x-www-form-urlencoded'},body:"text="+encodeURIComponent(txt)})
 .then(r=>r.text()).then(t=>aiCaseResult.innerHTML=t);
}

</script>

</body>
</html>
