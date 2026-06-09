<?php

session_start();

if (!isset($_SESSION['admin_id']))
{
    header("Location: adminlogin.php");
    exit();
}

include "db.php";

if(isset($_POST['update_status'])){

    $id = $_POST['request_id'];
    $status = $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE requests
         SET status='$status'
         WHERE id='$id'"
    );
}

$pendingCount = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM requests
 WHERE status='Pending'"
))['total'];

$paidCount = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM requests
 WHERE status='Paid'"
))['total'];

$readyCount = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM requests
 WHERE status='Ready To Claim'"
))['total'];

$releasedCount = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM requests
 WHERE status='Released'"
))['total'];

$where = "";

if(isset($_GET['status'])){

    $status = mysqli_real_escape_string(
        $conn,
        $_GET['status']
    );

    $where =
    "WHERE status='$status'";
}

$result = mysqli_query(
$conn,
"SELECT *
 FROM requests
 $where
 ORDER BY request_date DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Request Management</title>

<link rel="stylesheet" href="admin.css">

</head>

<body class="requests-page">

<header class="header">

    <img src="logo.png" class="logo">

    <div class="header-title">
        SCHOOL DOCUMENT<br>
        REQUEST SYSTEM
    </div>

</header>

<div class="sidebar">

    <ul>
        <li><a href="admindashboard.php">Dashboard</a></li>
        <li class="active"><a href="adminrequests.php">Request</a></li>
        <li><a href="adminpayments.php">Payments</a></li>
        <li><a href="admindocuments.php">Documents</a></li>
        <li><a href="adminreports.php">Reports</a></li>
        <li><a href="adminusers.php">Users</a></li>
        <li><a href="adminsettings.php">Settings</a></li>
        <li><a href="adminlogout.php">Logout</a></li>
    </ul>

</div>

<div class="main-content">

    <h1 class="page-title">
        📄 Request Management
    </h1>

    <div class="request-stats">

        <div class="stat-card">
            <h2><?php echo $pendingCount; ?></h2>
            <p>Pending</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $paidCount; ?></h2>
            <p>Paid</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $readyCount; ?></h2>
            <p>Ready To Claim</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $releasedCount; ?></h2>
            <p>Released</p>
        </div>

    </div>

    <div class="card">

        <div class="request-filters">

            <a href="adminrequests.php"
            class="filter-btn">
            All Requests
            </a>

            <a href="?status=Pending"
            class="filter-btn pending">
            Pending
            </a>

            <a href="?status=Paid"
            class="filter-btn paid">
            Paid
            </a>

            <a href="?status=Ready To Claim"
            class="filter-btn ready">
            Ready To Claim
            </a>

            <a href="?status=Released"
            class="filter-btn released">
            Released
            </a>

        </div>

    </div>

    <div class="card">

        <h2 class="card-title">
            Request List
        </h2>

        <div class="table-wrapper">

            <table class="request-table">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Student</th>
                        <th>Document</th>
                        <th>Date Requested</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['student_name']; ?></td>

                    <td><?php echo $row['document_name']; ?></td>

                    <td><?php echo $row['request_date']; ?></td>

                    <td>

                        <span class="status
                        <?php echo strtolower(str_replace(' ','-',$row['status'])); ?>">

                            <?php echo $row['status']; ?>

                        </span>

                    </td>

                    <td>

                        <form method="POST">

                            <input type="hidden"
                            name="request_id"
                            value="<?php echo $row['id']; ?>">

                            <select name="status">

                                <option>Pending</option>
                                <option>Paid</option>
                                <option>Ready To Claim</option>
                                <option>Released</option>

                            </select>

                            <button
                            type="submit"
                            class="update-btn">

                            Update

                            </button>

                        </form>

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