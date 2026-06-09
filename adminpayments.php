<?php

session_start();

if (!isset($_SESSION['admin_id']))
{
    header("Location: adminlogin.php");
    exit();
}

include "db.php";

if(isset($_POST['verify_payment'])){

    $id = intval($_POST['id']);

    mysqli_query(
        $conn,
        "UPDATE requests
        SET payment_status='PAID',
            status='Paid'
        WHERE id='$id'"
    );
}

$result = mysqli_query(
    $conn,
    "SELECT *
    FROM requests
    ORDER BY request_date DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Payments Management</title>

<link rel="stylesheet"
href="admin.css">

</head>

<body class="payments-page">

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

        <li class="active">
            <a href="adminpayments.php">
            Payments
            </a>
        </li>

        <li>
            <a href="admindocuments.php">
            Documents
            </a>
        </li>

        <li>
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
        💳 Payments Management
    </h1>

    <div class="card">

        <h2 class="card-title">
            Payment Verification
        </h2>

        <div class="table-wrapper">

            <table class="payments-table">

                <thead>

                    <tr>

                        <th>Queue No.</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Document</th>
                        <th>Amount</th>
                        <th>Payment Status</th>
                        <th>Request Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row =
                mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td>
                        <?php echo $row['queue_number']; ?>
                    </td>

                    <td>
                        <?php echo $row['student_id']; ?>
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

                        <span class="payment-status
                        <?php echo strtolower(
                        $row['payment_status']
                        ); ?>">

                        <?php
                        echo $row['payment_status'];
                        ?>

                        </span>

                    </td>

                    <td>

                        <span class="request-status
                        <?php echo strtolower(
                        str_replace(
                        ' ',
                        '-',
                        $row['status']
                        ));
                        ?>">

                        <?php
                        echo $row['status'];
                        ?>

                        </span>

                    </td>

                    <td>

                    <?php
                    if(
                    $row['payment_status']
                    == 'UNPAID'
                    ){
                    ?>

                    <form method="POST">

                        <input
                        type="hidden"
                        name="id"
                        value="<?php echo $row['id']; ?>">

                        <button
                        type="submit"
                        name="verify_payment"
                        class="verify-btn">

                        VERIFY PAYMENT

                        </button>

                    </form>

                    <?php
                    }else{
                        echo
                        "<span class='paid-label'>
                        Verified
                        </span>";
                    }
                    ?>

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