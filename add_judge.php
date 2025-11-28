<?php
// ----------------------------------------------------
// AUTH CHECK: Only logged in users can access this page
// ----------------------------------------------------
require 'includes/auth_check.php';

// ----------------------------------------------------
// DB CONNECTION: Connects to MySQL database
// ----------------------------------------------------
require 'includes/db_connect.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Judge</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- BOOTSTRAP CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ICONS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- GLOBAL CUSTOM STYLES -->
  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    /* ==========================================================
   GLASSMORPHISM LIGHT LAVENDER UI — ADD JUDGE PAGE
========================================================== */

/* BACKGROUND */
body {
  background: linear-gradient(180deg, #eef2ff, #f8f9ff);
  font-family: "Inter", sans-serif;
  color: #4b4b4b;
}

/* MAIN CONTENT */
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

/* -----------------------------------------
   GLASS CARD FORM BOX
----------------------------------------- */
.form-card {
  background: rgba(255,255,255,0.65);
  backdrop-filter: blur(22px) saturate(180%);
  -webkit-backdrop-filter: blur(22px) saturate(180%);

  padding: 32px;
  border-radius: 20px;

  border: 1px solid rgba(255,255,255,0.4);
  box-shadow: 0 10px 35px rgba(150,150,255,0.28);
}

/* SECTION TITLE */
.section-title {
  color: #6c63ff;
  font-size: 20px;
  margin-top: 30px;
  margin-bottom: 10px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
}

/* -----------------------------------------
   INPUT FIELDS (MODERN GLASS STYLE)
----------------------------------------- */
.input-modern {
  height: 48px;
  border-radius: 12px;

  background: rgba(255,255,255,0.85) !important;
  color: #333 !important;
  border: 1px solid rgba(150,150,255,0.35) !important;

  padding: 10px 14px;
  transition: 0.25s ease;
  font-size: 15px;

  backdrop-filter: blur(10px);
}

.input-modern:focus {
  border-color: #6c63ff !important;
  box-shadow: 0 0 0 4px rgba(108,99,255,0.25);
}

/* -----------------------------------------
   TEXTAREA FIX
----------------------------------------- */
textarea.input-modern {
  height: auto !important;
}

/* -----------------------------------------
   DROPDOWN (ADVANCED GLASS SELECT)
----------------------------------------- */
select.input-modern {
  appearance: none !important;
  background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='18' viewBox='0 0 20 20'><path d='M5.6 7.5L10 12l4.4-4.5 1 1L10 14 4.6 8.6z'/></svg>");
  background-repeat: no-repeat;
  background-position: right 14px center;
  padding-right: 40px;
}

select.input-modern option {
  background: white;
  color: black;
}

/* -----------------------------------------
   BUTTON — LAVENDER GRADIENT
----------------------------------------- */
.btn-gold {
  background: linear-gradient(90deg, #6c63ff, #a594ff);
  border: none;
  color: white;
  padding: 12px 20px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 15px;
  transition: 0.25s ease;
  box-shadow: 0 6px 18px rgba(108,99,255,0.25);
}

.btn-gold:hover {
  background: linear-gradient(90deg, #7a72ff, #b3a7ff);
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(108,99,255,0.35);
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

  <!-- SIDEBAR (LEFT PANEL) -->
  <?php include 'partials/sidebar.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="main">

    <!-- PAGE TITLE -->
    <h1 class="page-title fw-bold">
      <i class="fa-solid fa-user-tie"></i> Add New Judge
    </h1>

    <!-- FORM CARD -->
    <div class="form-card">

      <!-- ==========================================
           FORM START — Method POST
           This sends data to judge_controller.php
      ============================================ -->
      <form action="controllers/judge_controller.php" method="post" enctype="multipart/form-data">

        <!-- CONTROLLER ACTION -->
        <input type="hidden" name="action" value="add">

        <!-- =======================
             SECTION 1 – BASIC INFO
        ======================== -->
        <h4 class="section-title">
          <i class="fa-solid fa-id-card"></i> Judge Information
        </h4>

        <div class="row">
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input name="name" class="form-control input-modern mb-3" placeholder="Judge full name" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control input-modern mb-3" placeholder="Email ID" required>
          </div>
        </div>

        <!-- CONTACT + GENDER + EXPERIENCE -->
        <div class="row">
          <div class="col-md-4">
            <label class="form-label">Phone</label>
            <input name="phone" class="form-control input-modern mb-3" placeholder="Phone number">
          </div>

          <div class="col-md-4">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-control input-modern mb-3">
              <option>Male</option>
              <option>Female</option>
              <option>Other</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Experience (Years)</label>
            <input name="experience" type="number" class="form-control input-modern mb-3" placeholder="e.g., 10">
          </div>
        </div>

        <!-- =======================
             SECTION 2 – COURT DETAILS
        ======================== -->
        <h4 class="section-title">
          <i class="fa-solid fa-gavel"></i> Court & Role Details
        </h4>

        <div class="row">

          <div class="col-md-6">
            <label class="form-label">Specialization</label>
            <select name="specialization" class="form-control input-modern mb-3">
              <option>Criminal</option>
              <option>Civil</option>
              <option>Family</option>
              <option>Commercial</option>
              <option>Cyber Crime</option>
              <option>Property</option>
              <option>Consumer</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Court Type</label>
            <select name="court_type" class="form-control input-modern mb-3">
              <option>District Court</option>
              <option>High Court</option>
              <option>Supreme Court of India</option>
            </select>
          </div>

        </div>

        <div class="row">

          <div class="col-md-6">
            <label class="form-label">Courtroom Assigned</label>
            <input name="courtroom" class="form-control input-modern mb-3" placeholder="Room Number / Court Name">
          </div>

          <div class="col-md-6">
            <label class="form-label">Date of Appointment</label>
            <input name="appointed_on" type="date" class="form-control input-modern mb-3">
          </div>

        </div>

        <!-- =======================
             PROFILE PHOTO
        ======================== -->
        <h4 class="section-title">
          <i class="fa-solid fa-image"></i> Profile Photo
        </h4>

        <label class="form-label">Upload Photo (JPEG/PNG)</label>
        <input type="file" name="photo" class="form-control input-modern mb-3">

        <!-- =======================
             ACCOUNT STATUS
        ======================== -->
        <h4 class="section-title">
          <i class="fa-solid fa-toggle-on"></i> Account Status
        </h4>

        <select name="status" class="form-control input-modern mb-4">
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>

        <!-- SUBMIT BUTTON -->
        <div class="text-end">
          <button class="btn-gold">
            <i class="fa-solid fa-check"></i> Add Judge
          </button>
        </div>

      </form>
      <!-- ============= FORM END ============= -->

    </div>

  </div>
</div>

</body>
</html>
