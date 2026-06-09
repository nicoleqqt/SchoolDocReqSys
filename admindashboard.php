<?php

session_start();

if (!isset($_SESSION['admin_id']))
{
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

$total = 0;
$pending = 0;
$paid = 0;
$released = 0;

$totalQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM requests");

if($totalQuery)
{
    $total = mysqli_fetch_assoc($totalQuery)['total'];
}

$pendingQuery = mysqli_query($conn,
"SELECT COUNT(*) AS pending
FROM requests
WHERE status='Pending'");

if($pendingQuery)
{
    $pending = mysqli_fetch_assoc($pendingQuery)['pending'];
}

$paidQuery = mysqli_query($conn,
"SELECT COUNT(*) AS paid
FROM requests
WHERE status='Paid'");

if($paidQuery)
{
    $paid = mysqli_fetch_assoc($paidQuery)['paid'];
}

$releasedQuery = mysqli_query($conn,
"SELECT COUNT(*) AS released
FROM requests
WHERE status='Released'");

if($releasedQuery)
{
    $released = mysqli_fetch_assoc($releasedQuery)['released'];
}


$recentRequests = mysqli_query($conn,
"SELECT *
FROM requests
ORDER BY id DESC
LIMIT 10");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link rel="stylesheet" href="admin.css">

</head>
<body class="dashboard-page">

<header class="header">

    <img src="logo.png" alt="Logo" class="logo">

    <div class="header-title">
        SCHOOL DOCUMENT<br>
        REQUEST SYSTEM
    </div>

</header>

<div class="sidebar">

    <ul>
        <li class="active"><a href="admindashboard.php">Dashboard</a></li>
        <li><a href="adminrequests.php">Request</a></li>
        <li><a href="adminpayments.php">Payments</a></li>
        <li><a href="admindocuments.php">Documents</a></li>
        <li><a href="adminreports.php">Reports</a></li>
        <li><a href="adminusers.php">Users</a></li>
        <li><a href="adminsettings.php">Settings</a></li>
        <li><a href="adminlogout.php">Logout</a></li>
    </ul>

</div>

<div class="main-content">

    <h2 class="welcome">Dashboard Overview</h2>

    <div class="stats">

        <div class="card">
            <h2><?php echo $total; ?></h2>
            <p>Total Requests</p>
        </div>

        <div class="card">
            <h2><?php echo $pending; ?></h2>
            <p>Pending</p>
        </div>

        <div class="card">
            <h2><?php echo $paid; ?></h2>
            <p>Paid</p>
        </div>

        <div class="card">
            <h2><?php echo $released; ?></h2>
            <p>Released</p>
        </div>

    </div>

    <div class="table-container">

        <h2 class="table-title">Recent Requests</h2>

        <table>

            <thead>
                <tr>
                    <th>Queue Number</th>
                    <th>Student ID</th>
                    <th>Document</th>
                    <th>Status</th>
                    <th>Date Requested</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php

            if(mysqli_num_rows($recentRequests) > 0)
            {
                while($row = mysqli_fetch_assoc($recentRequests))
                {
                    ?>

                    <tr>

                        <td>
                            <?php echo $row['queue_number']; ?>
                        </td>

                        <td>
                            <?php echo $row['student_id']; ?>
                        </td>

                        <td>
                            <?php echo $row['document_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['status']; ?>
                        </td>

                        <td>
                            <?php echo $row['request_date']; ?>
                        </td>

                        <td>
                            <a href="viewrequest.php?id=<?php echo $row['id']; ?>" class="btn">
                                View
                            </a>
                        </td>

                    </tr>

                    <?php
                }
            }
            else
            {
                echo "
                <tr>
                    <td colspan='6'>
                        No requests found.
                    </td>
                </tr>";
            }

            ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>