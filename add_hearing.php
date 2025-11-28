<?php require 'includes/auth_check.php'; require 'includes/db_connect.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Schedule Hearing</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">

<style>

/* ==============================================
   PAGE BACKGROUND
================================================= */
body {
  background: linear-gradient(180deg, #eef2ff, #f8f9ff);
  font-family: "Inter", sans-serif;
  color: #4b4b4b;
}

.main {
  padding: 90px 35px;
}

/* PAGE TITLE */
.page-title {
  font-size: 32px;
  font-weight: 700;
  color: #6c63ff;
  display: flex;
  align-items: center;
  gap: 10px;
  text-shadow: 0 0 12px rgba(108,99,255,0.25);
}

/* ==============================================
   GLASSMORPHISM FORM CARD
================================================= */
.form-card {
  background: rgba(255,255,255,0.6);
  backdrop-filter: blur(20px) saturate(180%);
  -webkit-backdrop-filter: blur(20px) saturate(180%);
  border-radius: 20px;
  padding: 30px;
  border: 1px solid rgba(255,255,255,0.45);
  box-shadow: 0 10px 35px rgba(150,150,255,0.28);
  animation: fadeIn .4s ease;
}

/* Smooth appearance */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ==============================================
   FORM INPUTS (GLASS STYLE)
================================================= */
.form-control, select, textarea {
  height: 48px;
  border-radius: 12px !important;
  background: rgba(255,255,255,0.85) !important;
  border: 1px solid rgba(150,150,255,0.35) !important;
  backdrop-filter: blur(10px);
  box-shadow: none !important;
  transition: 0.25s ease;
}

textarea.form-control { height: auto; }

.form-control:focus {
  border-color: #6c63ff !important;
  box-shadow: 0 0 0 4px rgba(108,99,255,0.25) !important;
}

/* ==============================================
   BUTTON (PURPLE GRADIENT)
================================================= */
.btn-purple {
  background: linear-gradient(90deg,#6c63ff,#a594ff);
  color: #fff;
  padding: 12px 22px;
  border-radius: 12px;
  border: none;
  font-weight: 600;
  box-shadow: 0 5px 18px rgba(108,99,255,0.25);
  transition: 0.3s;
}

.btn-purple:hover {
  background: linear-gradient(90deg,#7a72ff,#b6a9ff);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(108,99,255,0.35);
}

/* RESPONSIVE */
@media (max-width:768px){
  .main { padding: 110px 20px; }
  .form-card { padding: 20px; }
}

</style>
</head>

<body>

<div class="app">
  <?php include 'partials/sidebar.php'; ?>

  <div class="main">

    <h1 class="page-title"><i class="fa-solid fa-gavel"></i> Schedule Hearing</h1>

    <div class="form-card">

      <form action="controllers/hearing_controller.php" method="post">
        <input type="hidden" name="action" value="add">

        <!-- CASE SELECT -->
        <label class="form-label fw-semibold">Select Case</label>
        <select name="case_id" class="form-control mb-3" required>
          <?php 
          $r = $conn->query("SELECT case_id, case_title FROM cases"); 
          while($x = $r->fetch_assoc())
            echo "<option value='{$x['case_id']}'>{$x['case_title']}</option>"; 
          ?>
        </select>

        <!-- JUDGE SELECT -->
        <label class="form-label fw-semibold">Assign Judge</label>
        <select name="judge_id" class="form-control mb-3" required>
          <?php 
          $r = $conn->query("SELECT judge_id, name FROM judges"); 
          while($x=$r->fetch_assoc())
            echo "<option value='{$x['judge_id']}'>{$x['name']}</option>"; 
          ?>
        </select>

        <!-- COURTROOM -->
        <label class="form-label fw-semibold">Courtroom</label>
        <select name="courtroom_id" class="form-control mb-3">
          <?php 
          $r = $conn->query("SELECT courtroom_id, room_no FROM courtrooms"); 
          while($x=$r->fetch_assoc())
            echo "<option value='{$x['courtroom_id']}'>Room {$x['room_no']}</option>"; 
          ?>
        </select>

        <!-- HEARING DATE -->
        <label class="form-label fw-semibold">Hearing Date</label>
        <input type="date" name="hearing_date" class="form-control mb-3" required>

        <!-- NOTES -->
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes" rows="3" class="form-control mb-4" placeholder="Additional details..."></textarea>

        <!-- SUBMIT -->
        <div class="text-end">
          <button class="btn-purple">
            <i class="fa-solid fa-calendar-check"></i> Schedule Hearing
          </button>
        </div>

      </form>

    </div>

  </div>
</div>

</body>
</html>
