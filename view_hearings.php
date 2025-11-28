<?php 
require 'includes/auth_check.php'; 
require 'includes/db_connect.php'; 
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Hearings</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Global Styles -->
  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    /* ==========================================================
       GLASSMORPHISM — HEARINGS PAGE
    ========================================================== */

    body {
      background: linear-gradient(180deg, #eef2ff, #f8f9ff);
      font-family: "Inter", sans-serif;
      color: #4b4b4b;
    }

    .main {
      padding: 90px 35px;
    }

    .page-title {
      font-size: 32px;
      font-weight: 700;
      color: #6c63ff;
      text-shadow: 0 0 12px rgba(108, 99, 255, 0.25);
      margin-bottom: 25px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    /* Glass Card */
    .card-custom {
      background: rgba(255, 255, 255, 0.6);
      backdrop-filter: blur(22px) saturate(180%);
      border-radius: 20px;
      padding: 25px;
      border: 1px solid rgba(255, 255, 255, 0.4);
      box-shadow: 0 10px 30px rgba(150, 150, 255, 0.22);
    }

    /* Table */
    .table-custom {
      width: 100%;
      border-collapse: collapse;
      color: #333;
    }

    .table-custom thead th {
      padding: 14px;
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(12px);
      border-bottom: 2px solid rgba(108, 99, 255, 0.25);
      color: #6c63ff;
      font-weight: 700;
      text-transform: uppercase;
      font-size: 14px;
    }

    .table-custom tbody td {
      padding: 14px;
      border-bottom: 1px solid rgba(150, 150, 255, 0.3);
    }

    .table-custom tbody tr:hover {
      background: rgba(255, 255, 255, 0.55);
      backdrop-filter: blur(10px);
    }

    /* Delete Button Glass Style */
    .btn-del {
      padding: 6px 12px;
      font-size: 12px;
      border-radius: 8px;
      font-weight: 600;
      border: 1px solid #ff6b6b;
      background: rgba(255, 120, 120, 0.25);
      color: #d9534f;
      transition: 0.25s ease;
    }

    .btn-del:hover {
      background: #ff6b6b;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 8px 18px rgba(255, 0, 0, 0.3);
    }

  </style>

</head>

<body>

  <div class="app">

    <?php include 'partials/sidebar.php'; ?>

    <div class="main">

      <h1 class="page-title">
        <i class="fa-solid fa-calendar-days"></i>
        Hearings
      </h1>

      <div class="card-custom">

        <table class="table-custom">
          <thead>
            <tr>
              <th>Case</th>
              <th>Judge</th>
              <th>Courtroom</th>
              <th>Date</th>
              <th>Notes</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $res = $conn->query("
                SELECT h.*, 
                       c.case_title, 
                       j.name, 
                       cr.room_no
                FROM hearings h
                JOIN cases c ON h.case_id = c.case_id
                JOIN judges j ON h.judge_id = j.judge_id
                LEFT JOIN courtrooms cr ON h.courtroom_id = cr.courtroom_id
                ORDER BY h.hearing_date DESC
            ");

            while ($r = $res->fetch_assoc()) {

              $room = $r['room_no'] ? "Room {$r['room_no']}" : "Not Assigned";

              echo "
              <tr>
                <td>{$r['case_title']}</td>
                <td>{$r['name']}</td>
                <td>{$room}</td>
                <td>{$r['hearing_date']}</td>
                <td>{$r['notes']}</td>

                <td>
                  <a 
                    href='controllers/hearing_controller.php?action=delete&id={$r['hearing_id']}'
                    class='btn-del'
                    onclick=\"return confirm('Are you sure you want to delete this hearing?');\"
                  >
                    <i class='fa-solid fa-trash'></i> Delete
                  </a>
                </td>
              </tr>
              ";
            }
            ?>
          </tbody>

        </table>

      </div>

    </div>
  </div>

</body>

</html>
