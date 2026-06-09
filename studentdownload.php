<?php
session_start();
include("config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}

if (!isset($_SESSION['assessment_download_count'])) {
    $_SESSION['assessment_download_count'] = 0;
}

if (!isset($_SESSION['assessment_last_download'])) {
    $_SESSION['assessment_last_download'] = 0;
}

if (isset($_GET['download'])) {

    $type = $_GET['download'];

    if ($type === "assessment") {

        $now = time();
        $count = $_SESSION['assessment_download_count'];
        $last = $_SESSION['assessment_last_download'];

        $wait30 = 30 * 60;
        $wait24 = 24 * 60 * 60;

        if ($count == 0) {
            $_SESSION['assessment_download_count'] = 1;
            $_SESSION['assessment_last_download'] = $now;
            header("Location: files/assessment-form.pdf");
            exit();
        }

        if ($count == 1) {
            if (($now - $last) < $wait30) {
                $_SESSION['error'] = "Wait 30 minutes before downloading the Assessment Form again.";
                header("Location: downloads.php");
                exit();
            }

            $_SESSION['assessment_download_count'] = 2;
            $_SESSION['assessment_last_download'] = $now;
            header("Location: files/assessment-form.pdf");
            exit();
        }

        if ($count >= 2) {
            if (($now - $last) < $wait24) {
                $_SESSION['error'] = "Wait 24 hours before downloading the Assessment Form again.";
                header("Location: downloads.php");
                exit();
            }

            $_SESSION['assessment_download_count'] = 1;
            $_SESSION['assessment_last_download'] = $now;
            header("Location: files/assessment-form.pdf");
            exit();
        }
    }

    if ($type === "registration") {
        header("Location: files/registration-form.pdf");
        exit();
    }

    if ($type === "clearance") {
        header("Location: files/clearance-form.pdf");
        exit();
    }
}

$popupMessage = null;

if (isset($_SESSION['error'])) {
    $popupMessage = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Downloads</title>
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
        <a href="studentdownload.php" class="active">Downloads</a>
        <a href="studentprofile.php">Profile</a>
        <a href="studentlogout.php">Logout</a>
    </div>

    <div class="request-container">

        <h2>Downloads</h2>

        <div class="download-notice">
            <div class="card-icon">ℹ️</div>
            <div class="card-body">
                <h3>Important Notice</h3>
                <p>This document is downloadable and does not require a request or payment.</p>
            </div>
        </div>

        <div class="download-grid">

            <div class="download-card">
                <div class="card-icon">📄</div>
                <div class="card-title">Assessment Form</div>
                <a href="?download=assessment" class="btn-download">Download</a>
            </div>

            <div class="download-card">
                <div class="card-icon">📄</div>
                <div class="card-title">Registration Form</div>
                <a href="?download=registration" class="btn-download">Download</a>
            </div>

            <div class="download-card">
                <div class="card-icon">📄</div>
                <div class="card-title">Clearance Form</div>
                <a href="?download=clearance" class="btn-download">Download</a>
            </div>

        </div>

    </div>
</div>

<?php if ($popupMessage): ?>
<div class="modal-overlay">

    <div class="modal-box">
        <div class="modal-icon">⚠️</div>

        <h3>Download Notice</h3>
        <p><?= $popupMessage ?></p>

        <div class="modal-actions">
            <a href="downloads.php" class="btn-secondary">Close</a>
            <a href="?download=assessment" class="btn-primary">Try Again</a>
        </div>
    </div>

</div>
<?php endif; ?>

</body>
</html>