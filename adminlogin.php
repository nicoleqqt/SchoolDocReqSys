<?php

session_start();
include("db.php");

$error = "";

if(isset($_SESSION['admin_id']))
{
    header("Location: admindashboard.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM admins
         WHERE username='$username'
         AND password='$password'"
    );

    if(mysqli_num_rows($query) == 1)
    {
        $admin = mysqli_fetch_assoc($query);

        $_SESSION['admin_id'] = $admin['id'];

        header("Location: admindashboard.php");
        exit();
    }
    else
    {
        $error = "Invalid Username or Password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body class="login-page">

    <div class="login-container">

        <img src="logo.png" alt="School Logo" class="login-logo">

        <h2 class="login-title">Admin Login</h2>

        <?php if(!empty($error)) { ?>
            <p style="color:red; margin-bottom:15px;">
                <?php echo $error; ?>
            </p>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Enter Username"
                    required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                    required>
            </div>

            <button type="submit" class="login-btn">
                Log In
            </button>

            <button type="button" class="forgot-btn">
                Forgot Password?
            </button>

        </form>

    </div>

</body>
</html>