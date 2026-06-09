<?php
session_start();
include("config.php");

$error = "";

if(isset($_POST['login'])){

    $student_id = mysqli_real_escape_string(
        $conn,
        $_POST['student_id']
    );

    $query = mysqli_query(
        $conn,
        "SELECT * FROM students
        WHERE student_id='$student_id'"
    );

    if(mysqli_num_rows($query) > 0){

        $student = mysqli_fetch_assoc($query);

        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['fullname'] = $student['fullname'];

        header("Location: studentdashboard.php");
        exit();
    }
    else{
        $error = "Student ID not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Login</title>

<link rel="stylesheet" href="student.css">
</head>

<body>

<div class="login-page">

    <div class="login-card">

        <img src="logo.png" alt="School Logo" class="logo">

        <h1>Student Login</h1>

        <?php if(!empty($error)){ ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="input-group">
                <label>Student ID</label>

                <input
                    type="text"
                    name="student_id"
                    placeholder="Ex. 23-12345"
                    required>
            </div>

            <button
                type="submit"
                name="login"
                class="submit-btn">
                Login
            </button>

        </form>

        <div class="footer-text">
            Access your requested documents securely.
            <br>
            Don't have an account? Go to registrar's office to register.
        </div>

    </div>

</div>

</body>
</html>