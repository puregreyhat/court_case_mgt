<?php 
require 'includes/auth_check.php'; 
require 'includes/db_connect.php'; 
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Cases</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
/* ==========================================================
   GLASSMORPHISM LAVENDER THEME
========================================================== */
body {
  background: linear-gradient(180deg, #eef2ff, #f8f9ff);
  font-family: "Inter", sans-serif;
  color: #4b4b4b;
}

.main { padding: 90px 35px; }

.page-title {
  font-size: 30px;
  font-weight: 700;
  color: #6c63ff;
  text-shadow: 0 0 12px rgba(108,99,255,0.25);
  display: flex;
  align-items: center;
  gap: 10px;
}

/* CARD */
.card-custom {
  background: rgba(255,255,255,0.6);
  backdrop-filter: blur(20px);
  border-radius: 18px;
  padding: 25px;
  border: 1px solid rgba(255,255,255,0.45);
  box-shadow: 0 10px 30px rgba(150,150,255,0.25);
}

/* SEARCH BOX */
#aiSearch {
  height: 48px;
  border-radius: 12px;
  padding: 10px 14px;
  margin-bottom: 20px;
  background: rgba(255,255,255,0.65);
  border: 1px solid rgba(180,180,255,0.45);
}

#aiSearch:focus {
  border-color: #6c63ff;
  box-shadow: 0 0 0 4px rgba(108,99,255,0.25);
}

/* TABLE */
.table-custom thead th {
  padding: 14px;
  background: rgba(255,255,255,0.75);
  color: #6c63ff;
  font-weight: 700;
  border-bottom: 2px solid rgba(108,99,255,0.25);
}

.table-custom td {
  padding: 14px;
  color: #444;
  border-bottom: 1px solid rgba(180,180,255,0.25);
}

.table-custom tbody tr:hover {
  background: rgba(255,255,255,0.55);
}
.btn-delete {
  padding: 6px 10px;
  background: rgba(255,200,200,0.3);
  color: #d9534f;
  border: 1px solid #ff6b6b;
  border-radius: 6px;
}
.btn-delete:hover {
  background: #ff6b6b;
  color: white;
}

</style>
</head>

<body>

<?php include 'partials/sidebar.php'; ?>

<div class="main">

  <h1 class="page-title"><i class="fa-solid fa-table-list"></i> Cases</h1>

  <div class="card-custom">

    <!-- 🔍 AI Search Box -->
    <input 
      class="form-control" 
      placeholder="🔍 Search (example: 'cyber crime cases', 'cases in November', 'judge Ramesh', 'high priority')"
      id="aiSearch" 
      onkeyup="runAISearch()"
    >

    <!-- RESULTS AREA -->
    <div id="searchResult"></div>

    <!-- DEFAULT TABLE -->
    <div id="defaultCaseTable">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>Title</th>
              <th>Type</th>
              <th>Petitioner</th>
              <th>Respondent</th>
              <th>Filed</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $res = $conn->query("SELECT * FROM cases ORDER BY filed_date DESC");

            while($r = $res->fetch_assoc()){
              echo "
              <tr>
                <td>{$r['case_title']}</td>
                <td>{$r['case_type']}</td>
                <td>{$r['petitioner']}</td>
                <td>{$r['respondent']}</td>
                <td>{$r['filed_date']}</td>

                <td>
                  <a 
                    class='btn-delete' 
                    href='controllers/case_controller.php?action=delete&id={$r['case_id']}'
                    onclick=\"return confirm('Are you sure you want to delete this case?');\"
                  >
                    <i class='fa-solid fa-trash'></i>
                  </a>
                </td>
              </tr>";
            }
            ?>
          </tbody>

        </table>
      </div>
    </div>

  </div>

</div>

<!-- ==========================================
     AI SEARCH SCRIPT
========================================== -->
<script>
function runAISearch() {

  let q = document.getElementById("aiSearch").value.toLowerCase();
  if(q.length === 0){
    document.getElementById("defaultCaseTable").style.display = "block";
    document.getElementById("searchResult").innerHTML = "";
    return;
  }

  let url = "";

  // AI Rules — Convert English → Filters
  if(q.includes("cyber")) url = "search_cases.php?type=Cyber";
  else if(q.includes("criminal")) url = "search_cases.php?type=Criminal";
  else if(q.includes("civil")) url = "search_cases.php?type=Civil";
  else if(q.includes("family")) url = "search_cases.php?type=Family";
  else if(q.includes("property")) url = "search_cases.php?type=Property";
  else if(q.includes("consumer")) url = "search_cases.php?type=Consumer";

  else if(q.includes("november")) url = "search_cases.php?month=11";
  else if(q.includes("december")) url = "search_cases.php?month=12";
  else if(q.includes("january")) url = "search_cases.php?month=1";

  else if(q.includes("high priority")) url = "search_cases.php?priority=High";
  else if(q.includes("urgent")) url = "search_cases.php?priority=Urgent";

  else if(q.includes("judge")) {
    let judgeName = q.split("judge")[1].trim();
    url = "search_cases.php?judge=" + judgeName;
  }

  // Fetch AI Search Results
  if(url !== ""){
    document.getElementById("defaultCaseTable").style.display = "none";

    fetch(url)
      .then(r => r.text())
      .then(data => {
        document.getElementById("searchResult").innerHTML = data;
      });
  }
}
</script>

</body>
</html>
