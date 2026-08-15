<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";
require_once "../vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Arial');

$dompdf = new Dompdf($options);

$report = $_GET['report'] ?? '';

$title = "";
$html = "";

$dateGenerated = date("F d, Y h:i A");

/*
|--------------------------------------------------------------------------
| SCHOLARS REPORT
|--------------------------------------------------------------------------
*/

if ($report == "scholars") {

    $title = "Scholars Report";

    $result = $conn->query("
        SELECT
            scholar_no,
            firstname,
            middlename,
            lastname,
            sex,
            status
        FROM scholars
ORDER BY lastname ASC    ");

    $html .= "
    <style>

    body{
        font-family:Arial,Helvetica,sans-serif;
        font-size:12px;
    }

    h2{
        text-align:center;
        margin-bottom:5px;
    }

    p{
        text-align:center;
        margin-top:0;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    th,td{
        border:1px solid #000;
        padding:8px;
    }

    th{
        background:#0d6efd;
        color:white;
    }

    </style>

    <h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>

    <p><strong>Scholars Report</strong></p>

    <p>Date Generated:
    {$dateGenerated}
    </p>

    <table>

    <tr>

    <th>Scholar No.</th>

    <th>Name</th>

    <th>Gender</th>

    <th>Status</th>

    </tr>
    ";

    while ($row = $result->fetch_assoc()) {

        $html .= "

        <tr>

        <td>{$row['scholar_no']}</td>

        <td>{$row['lastname']}, {$row['firstname']} {$row['middlename']}</td>

        <td>{$row['sex']}</td>

        <td>{$row['status']}</td>

        </tr>

        ";
    }

    $html .= "</table>";
}
/*
|--------------------------------------------------------------------------
| PROGRAMS REPORT
|--------------------------------------------------------------------------
*/ elseif ($report == "programs") {

    $title = "Programs Report";

    $result = $conn->query("
        SELECT
            program_code,
            qualification,
            duration,
            scholarship_type
        FROM programs
        ORDER BY qualification ASC
    ");

    $html .= "

    <style>

    body{
        font-family:Arial;
        font-size:12px;
    }

    h2{text-align:center;}

    p{text-align:center;}

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    th,td{
        border:1px solid black;
        padding:8px;
    }

    th{
        background:#198754;
        color:white;
    }

    </style>

    <h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>

    <p><strong>Programs Report</strong></p>

    <p>Date Generated: {$dateGenerated}</p>

    <table>

    <tr>

    <th>Program Code</th>

    <th>Qualification</th>

    <th>Duration</th>

    <th>Scholarship Type</th>

    </tr>

    ";

    while ($row = $result->fetch_assoc()) {

        $html .= "

        <tr>

        <td>{$row['program_code']}</td>

        <td>{$row['qualification']}</td>

        <td>{$row['duration']}</td>

        <td>{$row['scholarship_type']}</td>

        </tr>

        ";
    }

    $html .= "</table>";
}

/*
|--------------------------------------------------------------------------
| ALLOCATIONS REPORT
|--------------------------------------------------------------------------
*/ elseif ($report == "allocations") {

    $title = "Allocation Report";

    $result = $conn->query("

    SELECT

    s.scholar_no,

    CONCAT(
        s.lastname, ', ',
        s.firstname, ' ',
        IFNULL(s.middlename,'')
    ) AS scholar_name,

    p.program_code,

    p.qualification

    FROM allocations a

    INNER JOIN scholars s

    ON a.scholar_id=s.id

    INNER JOIN programs p

    ON a.program_id=p.id

    ORDER BY scholar_name ASC

    ");

    $html .= "

    <style>

    body{
        font-family:Arial;
        font-size:12px;
    }

    h2{text-align:center;}

    p{text-align:center;}

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    th,td{
        border:1px solid black;
        padding:8px;
    }

    th{
        background:#ffc107;
    }

    </style>

    <h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>

    <p><strong>Allocation Report</strong></p>

    <p>Date Generated: {$dateGenerated}</p>

    <table>

    <tr>

    <th>Scholar No.</th>

    <th>Scholar Name</th>

    <th>Program Code</th>

    <th>Qualification</th>

    </tr>

    ";

    while ($row = $result->fetch_assoc()) {

        $html .= "

        <tr>

        <td>{$row['scholar_no']}</td>

        <td>{$row['scholar_name']}</td>

        <td>{$row['program_code']}</td>

        <td>{$row['qualification']}</td>

        </tr>

        ";
    }

    $html .= "</table>";
}
/*
|--------------------------------------------------------------------------
| USERS REPORT
|--------------------------------------------------------------------------
*/ elseif ($report == "users") {

    $title = "Users Report";

    $result = $conn->query("

    SELECT

    fullname,

    username,

    role

    FROM users

    ORDER BY fullname ASC

    ");

    $html .= "

    <style>

    body{
        font-family:Arial;
        font-size:12px;
    }

    h2{text-align:center;}

    p{text-align:center;}

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    th,td{
        border:1px solid black;
        padding:8px;
    }

    th{
        background:#dc3545;
        color:white;
    }

    </style>

    <h2>TESDA Scholarship Allocation and Implementation Monitoring System</h2>

    <p><strong>Users Report</strong></p>

    <p>Date Generated: {$dateGenerated}</p>

    <table>

    <tr>

    <th>Full Name</th>

    <th>Username</th>

    <th>Role</th>

    </tr>

    ";

    while ($row = $result->fetch_assoc()) {

        $html .= "

        <tr>

        <td>{$row['fullname']}</td>

        <td>{$row['username']}</td>

        <td>{$row['role']}</td>

        </tr>

        ";
    }

    $html .= "</table>";
}

/*
|--------------------------------------------------------------------------
| INVALID REPORT
|--------------------------------------------------------------------------
*/ else {

    die("Invalid report selected.");
}

/*
|--------------------------------------------------------------------------
| GENERATE PDF
|--------------------------------------------------------------------------
*/

$dompdf->loadHtml($html);

$dompdf->setPaper("A4", "landscape");

$dompdf->render();

$dompdf->stream(

    str_replace(" ", "_", $title) . ".pdf",

    array(
        "Attachment" => true
    )

);

exit;
