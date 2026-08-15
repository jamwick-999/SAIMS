<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$report = $_GET['report'] ?? '';

$title = "";
$content = "";

$dateGenerated = date("F d, Y h:i A");
?>
<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Print Report</title>

<style>

body{
    font-family:Arial,Helvetica,sans-serif;
    margin:40px;
}

h2{
    text-align:center;
    margin-bottom:5px;
}

h3{
    text-align:center;
    margin-top:0;
}

p{
    text-align:center;
}

table{

    width:100%;

    border-collapse:collapse;

    margin-top:20px;

}

th,td{

    border:1px solid black;

    padding:8px;

    font-size:13px;

}

th{

    background:#e9ecef;

}

@media print{

button{

display:none;

}

}

</style>

</head>

<body>

<button onclick="window.print()">🖨 Print Report</button>
<?php

/*
|--------------------------------------------------------------------------
| SCHOLARS REPORT
|--------------------------------------------------------------------------
*/

if($report=="scholars"){

echo "<h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>";
echo "<h3>Scholars Report</h3>";
echo "<p>Date Generated: {$dateGenerated}</p>";

$result=$conn->query("
SELECT
scholar_no,
firstname,
middlename,
lastname,
sex,
status
FROM scholars
ORDER BY lastname ASC
");

if(!$result){
die("SQL Error: ".$conn->error);
}

echo "<table>";

echo "
<tr>
<th>Scholar No.</th>
<th>Name</th>
<th>Gender</th>
<th>Status</th>
</tr>
";

while($row=$result->fetch_assoc()){

echo "
<tr>
<td>{$row['scholar_no']}</td>
<td>{$row['lastname']}, {$row['firstname']} {$row['middlename']}</td>
<td>{$row['sex']}</td>
<td>{$row['status']}</td>
</tr>
";

}

echo "</table>";

}

/*
|--------------------------------------------------------------------------
| PROGRAMS REPORT
|--------------------------------------------------------------------------
*/

elseif($report=="programs"){

echo "<h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>";
echo "<h3>Programs Report</h3>";
echo "<p>Date Generated: {$dateGenerated}</p>";

$result=$conn->query("
SELECT
program_code,
qualification,
duration,
scholarship_type
FROM programs
ORDER BY qualification ASC
");

if(!$result){
die("SQL Error: ".$conn->error);
}

echo "<table>";

echo "
<tr>
<th>Program Code</th>
<th>Qualification</th>
<th>Duration</th>
<th>Scholarship Type</th>
</tr>
";

while($row=$result->fetch_assoc()){

echo "
<tr>
<td>{$row['program_code']}</td>
<td>{$row['qualification']}</td>
<td>{$row['duration']}</td>
<td>{$row['scholarship_type']}</td>
</tr>
";

}

echo "</table>";

}
/*
|--------------------------------------------------------------------------
| ALLOCATIONS REPORT
|--------------------------------------------------------------------------
*/

elseif($report=="allocations"){

echo "<h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>";
echo "<h3>Allocation Report</h3>";
echo "<p>Date Generated: {$dateGenerated}</p>";

$result=$conn->query("
SELECT
s.scholar_no,
CONCAT(
s.lastname, ', ',
s.firstname, ' ',
IFNULL(s.middlename,'')
) AS scholar_name,
p.program_code,
p.qualification,
a.training_center,
a.status
FROM allocations a
INNER JOIN scholars s ON a.scholar_id=s.id
INNER JOIN programs p ON a.program_id=p.id
ORDER BY scholar_name ASC
");

if(!$result){
die("SQL Error: ".$conn->error);
}

echo "<table>";

echo "
<tr>
<th>Scholar No.</th>
<th>Scholar Name</th>
<th>Program</th>
<th>Qualification</th>
<th>Training Center</th>
<th>Status</th>
</tr>
";

while($row=$result->fetch_assoc()){

echo "
<tr>
<td>{$row['scholar_no']}</td>
<td>{$row['scholar_name']}</td>
<td>{$row['program_code']}</td>
<td>{$row['qualification']}</td>
<td>{$row['training_center']}</td>
<td>{$row['status']}</td>
</tr>
";

}

echo "</table>";

}

/*
|--------------------------------------------------------------------------
| USERS REPORT
|--------------------------------------------------------------------------
*/

elseif($report=="users"){

echo "<h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>";
echo "<h3>Users Report</h3>";
echo "<p>Date Generated: {$dateGenerated}</p>";

$result=$conn->query("
SELECT
fullname,
username,
role
FROM users
ORDER BY fullname ASC
");

if(!$result){
die("SQL Error: ".$conn->error);
}

echo "<table>";

echo "
<tr>
<th>Full Name</th>
<th>Username</th>
<th>Role</th>
</tr>
";

while($row=$result->fetch_assoc()){

echo "
<tr>
<td>{$row['fullname']}</td>
<td>{$row['username']}</td>
<td>{$row['role']}</td>
</tr>
";

}

echo "</table>";

}

else{

echo "<h2>Invalid Report</h2>";

}

echo "
<br><br>

<p style='text-align:right;'>
Prepared by:<br><br>
_________________________<br>
System Administrator
</p>

<script>
window.onload=function(){
window.print();
}
</script>

</body>
</html>
";