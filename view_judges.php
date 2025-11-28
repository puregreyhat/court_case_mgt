<?php
require 'includes/auth_check.php';
require 'includes/db_connect.php';
?>
<?php include 'partials/sidebar.php'; ?>

<!doctype html>
<html>
<head><meta charset="utf-8"><title>View Judges</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>
    /* ==========================================================
   GLASSMORPHISM LAVENDER UI — VIEW JUDGES PAGE
========================================================== */

body {
  background: linear-gradient(180deg, #eef2ff, #f8f9ff);
  font-family: "Inter", sans-serif;
  color: #4b4b4b;
}

/* MAIN CONTENT SPACING */
.main {
  padding: 90px 35px;
}

/* PAGE TITLE */
.page-title {
  font-size: 30px;
  font-weight: 700;
  color: #6c63ff;
  text-shadow: 0 0 12px rgba(108,99,255,.25);
  margin-bottom: 20px;
}

/* CARD */
.card-custom {
  background: rgba(255,255,255,0.6);
  padding: 25px;
  border-radius: 18px;
  border: 1px solid rgba(255,255,255,0.4);
  backdrop-filter: blur(20px);
  box-shadow: 0 10px 35px rgba(150,150,255,0.25);
}

/* SEARCH BOX */
.card-custom input {
  height: 48px;
  border-radius: 12px;
  background: rgba(255,255,255,0.85);
  border: 1px solid rgba(150,150,255,0.35);
  padding: 12px 15px;
  margin-bottom: 20px;
  transition: .25s ease;
}

.card-custom input:focus {
  border-color: #6c63ff;
  box-shadow: 0 0 0 4px rgba(108,99,255,0.25);
}

/* TABLE */
.table-custom {
  width: 100%;
  border-collapse: collapse;
  font-size: 15px;
  color: #333;
}

.table-custom thead th {
  padding: 14px;
  background: rgba(255,255,255,0.75);
  backdrop-filter: blur(12px);
  border-bottom: 2px solid rgba(108,99,255,0.25);
  color: #6c63ff;
  font-size: 14px;
  font-weight: bold;
  text-transform: uppercase;
}

.table-custom tbody tr {
  transition: 0.25s ease;
}

.table-custom tbody tr:hover {
  background: rgba(255,255,255,0.55);
  backdrop-filter: blur(10px);
}

.table-custom td {
  padding: 14px;
  border-bottom: 1px solid rgba(150,150,255,0.25);
  color: #444;
}

/* DELETE BUTTON */
.btn-outline {
  border: 1px solid #ff6b6b !important;
  color: #d9534f !important;
  font-weight: 600;
  border-radius: 8px;
  padding: 6px 12px;
  transition: .25s ease;
}

.btn-outline:hover {
  background: #ff6b6b;
  color: #fff !important;
  box-shadow: 0px 6px 18px rgba(255,0,0,0.25);
}

/* SMALL BUTTON */
.btn-sm {
  font-size: 12px;
}

@media (max-width:768px) {
  .main { padding: 110px 20px; }
  .page-title { font-size: 24px; }
}

</style>
</head>

<body>
<div class="app">
  <?php include 'partials/sidebar.php'; ?>
  <div class="main">
    <h1 class="page-title">Judges</h1>
    <div class="card-custom">
      <input class="form-control mb-3" placeholder="Search..." data-search-target="#judgesTable">
      <div class="table-responsive">
        <table id="judgesTable" class="table-custom">
          <thead><tr><th>Name</th><th>Specialization</th><th>Experience</th><th>Phone</th><th>Action</th></tr></thead>
          <tbody>
          <?php
          $res = $conn->query("SELECT * FROM judges ORDER BY name");
          while($r = $res->fetch_assoc()){
            echo "<tr><td>{$r['name']}</td><td>{$r['specialization']}</td><td>{$r['experience']}</td><td>{$r['phone']}</td>
            <td><a class='btn btn-outline btn-sm' href='controllers/judge_controller.php?action=delete&id={$r['judge_id']}'>Delete</a></td></tr>";
          }
          ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
