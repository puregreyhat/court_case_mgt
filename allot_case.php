<?php require 'includes/auth_check.php'; require 'includes/db_connect.php'; ?>
<!doctype html><html><head><meta charset="utf-8"><title>Allot Case</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">

<style>
    /* ==========================================================
   GLASSMORPHISM LAVENDER UI — ALLOT CASE PAGE
========================================================== */

body {
  background: linear-gradient(180deg, #eef2ff, #f8f9ff);
  font-family: "Inter", sans-serif;
  color: #4b4b4b;
}

/* MAIN AREA */
.main {
  padding: 90px 35px;
}

/* PAGE TITLE */
.page-title {
  font-size: 30px;
  font-weight: 700;
  color: #6c63ff;
  display: flex;
  align-items: center;
  gap: 10px;
  text-shadow: 0 0 10px rgba(108,99,255,0.25);
  margin-bottom: 25px;
}

/* -----------------------------------------
   FORM GLASS CARD
----------------------------------------- */
.form-card {
  background: rgba(255,255,255,0.6);
  backdrop-filter: blur(22px) saturate(180%);
  -webkit-backdrop-filter: blur(22px) saturate(180%);

  border-radius: 20px;
  padding: 28px;
  border: 1px solid rgba(255,255,255,0.4);
  box-shadow: 0 10px 30px rgba(150,150,255,0.25);
  margin-bottom: 20px;
}

/* LABEL */
.form-label {
  color: #6c63ff;
  font-weight: 600;
  margin-bottom: 5px;
}

/* INPUT / SELECT */
.form-control {
  height: 48px;
  border-radius: 12px !important;
  background: rgba(255,255,255,0.85) !important;
  color: #333 !important;
  border: 1px solid rgba(150,150,255,0.35) !important;
  padding: 10px 14px;
  transition: 0.25s ease;
  backdrop-filter: blur(10px);
}

.form-control:focus {
  border-color: #6c63ff !important;
  box-shadow: 0 0 0 4px rgba(108,99,255,0.22);
}

/* SELECT DROPDOWN (Custom Arrow) */
select.form-control {
  appearance: none !important;
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 40px;

  background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='20' viewBox='0 0 20 20'><path d='M5.6 7.5L10 12l4.4-4.5 1 1L10 14 4.6 8.6z'/></svg>");
}

/* -----------------------------------------
   BUTTON
----------------------------------------- */
.btn-primary {
  background: linear-gradient(90deg, #6c63ff, #a594ff);
  border: none !important;
  color: white !important;
  padding: 12px 20px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 15px;
  transition: 0.25s ease;
  box-shadow: 0 6px 16px rgba(108,99,255,0.28);
}

.btn-primary:hover {
  background: linear-gradient(90deg, #7b73ff, #b3a7ff);
  transform: translateY(-3px);
  box-shadow: 0 10px 22px rgba(108,99,255,0.35);
}

/* -----------------------------------------
   CURRENT ALLOTMENTS TABLE
----------------------------------------- */
.card-custom {
  background: rgba(255,255,255,0.55);
  padding: 25px;
  border-radius: 18px;
  border: 1px solid rgba(255,255,255,0.4);
  backdrop-filter: blur(20px);
  box-shadow: 0 10px 30px rgba(150,150,255,0.22);
}

.card-custom h5 {
  color: #6c63ff;
  font-weight: 700;
  margin-bottom: 15px;
}

/* TABLE */
.table-custom {
  width: 100%;
  border-collapse: collapse;
  color: #333;
}

.table-custom thead th {
  padding: 14px;
  background: rgba(255,255,255,0.75);
  backdrop-filter: blur(12px);
  font-size: 14px;
  font-weight: bold;
  color: #6c63ff;
  border-bottom: 2px solid rgba(108,99,255,0.25);
}

.table-custom tbody td {
  padding: 14px;
  border-bottom: 1px solid rgba(150,150,255,0.35);
}

.table-custom tbody tr:hover {
  background: rgba(255,255,255,0.5);
  backdrop-filter: blur(8px);
}

/* RESPONSIVE FIX */
@media(max-width:768px){
  .main { padding: 110px 20px; }
}

</style></head><body>
<div class="app"><?php include 'partials/sidebar.php'; ?>
  <div class="main"><h1 class="page-title">Allot Case</h1>

    <div class="form-card">
      <form action="controllers/allotment_controller.php" method="post">
        <input type="hidden" name="action" value="allot">
        <label class="form-label">Select Case</label>
        <select name="case_id" class="form-control mb-3" required>
          <option value="">-- choose case --</option>
          <?php $res=$conn->query("SELECT case_id,case_title FROM cases WHERE case_id NOT IN (SELECT case_id FROM case_allotment)"); while($r=$res->fetch_assoc()) echo "<option value='{$r['case_id']}'>{$r['case_title']}</option>"; ?>
        </select>

        <label class="form-label">Priority</label>
        <select name="priority" class="form-control mb-3"><option>Medium</option><option>High</option><option>Low</option></select>

        <button class="btn btn-primary">Auto Allot (least loaded)</button>
      </form>
    </div>

    <div class="mt-4 card-custom">
      <h5>Current Allotments</h5>
      <table class="table-custom"><thead><tr><th>Case</th><th>Judge</th><th>Date</th></tr></thead><tbody>
        <?php
        $res = $conn->query("SELECT ca.allotment_date, c.case_title, j.name FROM case_allotment ca JOIN cases c ON ca.case_id=c.case_id JOIN judges j ON ca.judge_id=j.judge_id ORDER BY ca.allotment_date DESC");
        while($r=$res->fetch_assoc()) echo "<tr><td>{$r['case_title']}</td><td>{$r['name']}</td><td>{$r['allotment_date']}</td></tr>";
        ?>
      </tbody></table>
    </div>

  </div></div></body></html>
