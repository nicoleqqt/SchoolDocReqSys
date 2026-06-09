<?php

session_start();

if (!isset($_SESSION['admin_id']))
{
    header("Location: adminlogin.php");
    exit();
}

include "db.php";


$dailyRequests = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) total
        FROM requests
        WHERE DATE(request_date)=CURDATE()"
    )
)['total'];

$monthlyRequests = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) total
        FROM requests
        WHERE MONTH(request_date)=MONTH(NOW())
        AND YEAR(request_date)=YEAR(NOW())"
    )
)['total'];

$yearlyRequests = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) total
        FROM requests
        WHERE YEAR(request_date)=YEAR(NOW())"
    )
)['total'];

$type = isset($_GET['type'])
        ? $_GET['type']
        : 'daily';

switch($type){

    case 'monthly':

        $query = "
        SELECT *
        FROM requests
        WHERE MONTH(request_date)=MONTH(NOW())
        AND YEAR(request_date)=YEAR(NOW())
        ORDER BY request_date DESC
        ";

    break;

    case 'yearly':

        $query = "
        SELECT *
        FROM requests
        WHERE YEAR(request_date)=YEAR(NOW())
        ORDER BY request_date DESC
        ";

    break;

    default:

        $query = "
        SELECT *
        FROM requests
        WHERE DATE(request_date)=CURDATE()
        ORDER BY request_date DESC
        ";
}

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Reports</title>

<link rel="stylesheet"
href="admin.css">

</head>

<body class="reports-page">

<header class="header">

    <img src="logo.png"
    class="logo">

    <div class="header-title">
        SCHOOL DOCUMENT<br>
        REQUEST SYSTEM
    </div>

</header>

<div class="sidebar">

    <ul>

        <li>
            <a href="admindashboard.php">
            Dashboard
            </a>
        </li>

        <li>
            <a href="adminrequests.php">
            Request
            </a>
        </li>

        <li>
            <a href="adminpayments.php">
            Payments
            </a>
        </li>

        <li>
            <a href="admindocuments.php">
            Documents
            </a>
        </li>

        <li class="active">
            <a href="adminreports.php">
            Reports
            </a>
        </li>

        <li>
            <a href="adminusers.php">
            Users
            </a>
        </li>

        <li>
            <a href="adminsettings.php">
            Settings
            </a>
        </li>

        <li>
            <a href="adminlogout.php">
            Logout
            </a>
        </li>

    </ul>

</div>

<div class="main-content">

    <h1 class="page-title">
        📊 Reports Monitoring
    </h1>

    <!-- REPORT CARDS -->

    <div class="report-cards">

        <div class="report-card">

            <h2>
                <?php echo $dailyRequests; ?>
            </h2>

            <p>
                Daily Requests
            </p>

        </div>

        <div class="report-card">

            <h2>
                <?php echo $monthlyRequests; ?>
            </h2>

            <p>
                Monthly Requests
            </p>

        </div>

        <div class="report-card">

            <h2>
                <?php echo $yearlyRequests; ?>
            </h2>

            <p>
                Yearly Requests
            </p>

        </div>

    </div>

    <div class="card">

        <div class="report-menu">

            <a href="?type=daily"
            class="report-btn">

            Daily

            </a>

            <a href="?type=monthly"
            class="report-btn">

            Monthly

            </a>

            <a href="?type=yearly"
            class="report-btn">

            Yearly

            </a>

        </div>

    </div>

    <div class="card">

        <h2 class="card-title">

            Request Report

        </h2>

        <div class="table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>

                        <th>Queue</th>
                        <th>Student</th>
                        <th>Document</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                while(
                $row =
                mysqli_fetch_assoc($result)
                ){
                ?>

                <tr>

                    <td>
                    <?php echo $row['queue_number']; ?>
                    </td>

                    <td>
                    <?php echo $row['student_name']; ?>
                    </td>

                    <td>
                    <?php echo $row['document_name']; ?>
                    </td>

                    <td>
                    ₱<?php echo $row['amount']; ?>
                    </td>

                    <td>
                    <?php echo $row['status']; ?>
                    </td>

                    <td>
                    <?php echo $row['request_date']; ?>
                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>