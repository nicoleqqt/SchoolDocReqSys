<?php
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: studentlogin.php");
    exit();
}

include("config.php");

$student_id = $_SESSION['student_id'];

$total_requests = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
        FROM requests
        WHERE student_id='$student_id'"
    )
);

$pending = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
        FROM requests
        WHERE student_id='$student_id'
        AND status='Pending'"
    )
);

$paid = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
        FROM requests
        WHERE student_id='$student_id'
        AND status='Paid'"
    )
);

$completed = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
        FROM requests
        WHERE student_id='$student_id'
        AND status='Completed'"
    )
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="student.css">
</head>
<body>

<div class="dashboard-container">

    <!-- HEADER -->
    <div class="top-header">

        <div class="logo-section">

            <img src="logo.png" class="header-logo">

            <div class="system-title">
                <h1>
                    SCHOOL DOCUMENT<br>
                    REQUEST SYSTEM
                </h1>
            </div>

        </div>

    </div>

    <div class="navbar">

        <a href="studentdashboard.php" class="active">
            Dashboard
        </a>

        <a href="studentrequest-document.php">
            Request Document
        </a>

        <a href="studentmy-requests.php">
            My Requests
        </a>

        <a href="studentdownload.php">
            Downloads
        </a>

        <a href="studentprofile.php">
            Profile
        </a>

        <a href="studentlogout.php">
            Logout
        </a>

    </div>

    <div class="welcome-box">
        Welcome,
        <b><?php echo $_SESSION['fullname']; ?></b>
    </div>

    <div class="stats-container">

        <div class="stat-card">
            <h2><?php echo $total_requests['total']; ?></h2>
            <p>Total Requests</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $pending['total']; ?></h2>
            <p>Pending</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $paid['total']; ?></h2>
            <p>Paid</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $completed['total']; ?></h2>
            <p>Completed</p>
        </div>

    </div>

    <div class="table-container">

        <h2>RECENT REQUESTS</h2>

        <table>

            <thead>
                <tr>
                    <th>Queue Number</th>
                    <th>Document</th>
                    <th>Status</th>
                    <th>Date Requested</th>
                </tr>
            </thead>

            <tbody>

            <?php

            $requests = mysqli_query(
                $conn,
                "SELECT *
                FROM requests
                WHERE student_id='$student_id'
                ORDER BY request_date DESC
                LIMIT 5"
            );

            if(mysqli_num_rows($requests) > 0){

                while($row = mysqli_fetch_assoc($requests)){
            ?>

                <tr>
                    <td><?php echo $row['queue_number']; ?></td>
                    <td><?php echo $row['document_name']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <?php echo date('M d Y', strtotime($row['request_date'])); ?>
                    </td>
                </tr>

            <?php
                }
            }
            else{
            ?>

                <tr>
                    <td colspan="4" style="text-align:center;">
                        No requests found.
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="view-btn-container">

        <button
            class="view-btn"
            onclick="window.location.href='studentmy-requests.php'">

            View All Requests

        </button>

    </div>

</div>

</body>
</html>