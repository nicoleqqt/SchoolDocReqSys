<?php
session_start();
include("config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}

$id = $_SESSION['student_id'];

$result = mysqli_query(
    $conn,
    "SELECT *
     FROM requests
     WHERE student_id='$id'
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Requests</title>
    <link rel="stylesheet" href="student.css">
</head>

<body>

<div class="dashboard-container">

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
        <a href="studentdashboard.php">Dashboard</a>
        <a href="studentrequest-document.php">Request Document</a>
        <a href="studentmy-requests.php" class="active">My Requests</a>
        <a href="studentdownload.php">Downloads</a>
        <a href="studentprofile.php">Profile</a>
        <a href="studentlogout.php">Logout</a>
    </div>

    <div class="request-container">

        <h2>My Requests</h2>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Queue No.</th>
                        <th>Document</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td><?= $row['queue_number']; ?></td>
                            <td><?= $row['document_name']; ?></td>

                            <!-- AMOUNT FIX -->
                            <td>
                                <?= ($row['amount'] > 0)
                                    ? "₱" . number_format($row['amount'], 2)
                                    : "N/A"; ?>
                            </td>

                            <td>
                                <?php
                                $downloadableForms = [
                                    "Assessment Form",
                                    "Clearance Form",
                                    "Registration Form"
                                ];

                                if (in_array($row['document_name'], $downloadableForms)) {
                                    echo "Available for Download";
                                } else {
                                    echo $row['status'];
                                }
                                ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" style="text-align:center;">
                            No requests found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

        <div class="submit-area">
            <a href="studentdashboard.php">
                <button class="submit-btn">
                    Back to Dashboard
                </button>
            </a>
        </div>

    </div>

</div>

</body>
</html>