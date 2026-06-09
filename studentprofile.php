<?php
session_start();
include("config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}

$id = $_SESSION['student_id'];

$query = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$id'");
$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="student.css">
</head>

<body>

<div class="dashboard-container">

    <div class="top-header">
        <div class="logo-section">
            <img src="logo.png" class="header-logo">
            <div class="system-title">
                <h1>SCHOOL DOCUMENT<br>REQUEST SYSTEM</h1>
            </div>
        </div>
    </div>

    <div class="navbar">
        <a href="studentdashboard.php">Dashboard</a>
        <a href="studentrequest-document.php">Request Document</a>
        <a href="studentmy-requests.php">My Requests</a>
        <a href="studentdownload.php">Downloads</a>
        <a href="studentprofile.php" class="active">Profile</a>
        <a href="studentlogout.php">Logout</a>
    </div>

    <div class="request-container">

        <h2>Student Information</h2>

        <div class="profile-card">

            <div class="profile-avatar">
                👤
            </div>

            <div class="profile-info">

                <div class="info-row">
                    <span class="label">Name:</span>
                    <span class="value"><?php echo $row['fullname']; ?></span>
                </div>

                <div class="info-row">
                    <span class="label">Student ID:</span>
                    <span class="value"><?php echo $row['student_id']; ?></span>
                </div>

                <div class="info-row">
                    <span class="label">Course:</span>
                    <span class="value"><?php echo $row['course']; ?></span>
                </div>

                <div class="info-row">
                    <span class="label">Year Level:</span>
                    <span class="value"><?php echo $row['year_level']; ?></span>
                </div>

                <div class="info-row">
                    <span class="label">Email:</span>
                    <span class="value"><?php echo $row['email']; ?></span>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>