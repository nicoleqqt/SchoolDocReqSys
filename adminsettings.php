<?php

session_start();
if (!isset($_SESSION['admin_id']))
{
    header("Location: adminlogin.php");
    exit();
}

include "db.php";

$admin_id = $_SESSION['admin_id'];

$message = "";

if(isset($_POST['update_password'])){

    $current_password =
    md5($_POST['current_password']);

    $new_password =
    $_POST['new_password'];

    $confirm_password =
    $_POST['confirm_password'];

    $admin =
    mysqli_query(
    $conn,
    "SELECT *
    FROM admins
    WHERE id='$admin_id'"
    );

    $row =
    mysqli_fetch_assoc($admin);

    if(
    $current_password
    !=
    $row['password']
    ){

        $message =
        "Current password is incorrect.";

    }
    elseif(
    $new_password
    !=
    $confirm_password
    ){

        $message =
        "Passwords do not match.";

    }
    else{

        $newPassword =
        md5($new_password);

        mysqli_query(
        $conn,
        "UPDATE admins
        SET password='$newPassword'
        WHERE id='$admin_id'"
        );

        $message =
        "Password updated successfully.";

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Settings</title>

<link rel="stylesheet"
href="admin.css">

</head>

<body class="settings-page">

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

        <li class="active">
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

        ⚙️ Change Password

    </h1>

    <div class="settings-card">

        <h2 class="card-title">

            Admin Account Security

        </h2>

        <?php if($message!=""){ ?>

        <div class="message-box">

            <?php echo $message; ?>

        </div>

        <?php } ?>

        <form
        method="POST"
        class="password-form">

            <div class="form-group">

                <label>
                Current Password
                </label>

                <input
                type="password"
                name="current_password"
                required>

            </div>

            <div class="form-group">

                <label>
                New Password
                </label>

                <input
                type="password"
                name="new_password"
                required>

            </div>

            <div class="form-group">

                <label>
                Confirm Password
                </label>

                <input
                type="password"
                name="confirm_password"
                required>

            </div>

            <button
            type="submit"
            name="update_password"
            class="update-password-btn">

            UPDATE PASSWORD

            </button>

        </form>

    </div>

</div>

</body>
</html>