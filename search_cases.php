<?php
require 'includes/db_connect.php';

$sql = "SELECT * FROM cases WHERE 1=1 ";

// TYPE FILTER
if(isset($_GET['type'])){
    $type = $_GET['type'];
    $sql .= " AND case_type LIKE '%$type%'";
}

// MONTH FILTER
if(isset($_GET['month'])){
    $m = intval($_GET['month']);
    $sql .= " AND MONTH(filed_date) = $m";
}

// PRIORITY FILTER
if(isset($_GET['priority'])){
    $p = $_GET['priority'];
    $sql .= " AND priority = '$p'";
}

// JUDGE NAME FILTER
if(isset($_GET['judge'])){
    $j = $_GET['judge'];
    $sql .= " AND judge_name LIKE '%$j%'";
}

// EXECUTE
$res = $conn->query($sql);

echo "
<div class='table-responsive'>
<table class='table-custom'>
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
";

while($r = $res->fetch_assoc()){
echo "
<tr>
<td>{$r['case_title']}</td>
<td>{$r['case_type']}</td>
<td>{$r['petitioner']}</td>
<td>{$r['respondent']}</td>
<td>{$r['filed_date']}</td>

<td>
  <a class='btn-delete' 
     href='controllers/case_controller.php?action=delete&id={$r['case_id']}'>
     <i class='fa-solid fa-trash'></i>
  </a>
</td>
</tr>
";
}

echo "</tbody></table></div>";
