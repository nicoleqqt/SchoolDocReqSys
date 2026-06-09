<?php

session_start();

if (!isset($_SESSION['admin_id']))
{
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

if(isset($_POST['add_student'])){

    $student_id = mysqli_real_escape_string($conn,$_POST['student_id']);
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $course = mysqli_real_escape_string($conn,$_POST['course']);
    $year_level = mysqli_real_escape_string($conn,$_POST['year_level']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);

    mysqli_query($conn,"
        INSERT INTO students(
            student_id,
            fullname,
            course,
            year_level,
            email
        )
        VALUES(
            '$student_id',
            '$fullname',
            '$course',
            '$year_level',
            '$email'
        )
    ");

    header("Location: users.php");
    exit();
}

if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"
        DELETE FROM students
        WHERE id='$id'
    ");

    header("Location: users.php");
    exit();
}

if(isset($_POST['update_student'])){

    $id = intval($_POST['id']);

    $student_id = mysqli_real_escape_string($conn,$_POST['student_id']);
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $course = mysqli_real_escape_string($conn,$_POST['course']);
    $year_level = mysqli_real_escape_string($conn,$_POST['year_level']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);

    mysqli_query($conn,"
        UPDATE students
        SET
            student_id='$student_id',
            fullname='$fullname',
            course='$course',
            year_level='$year_level',
            email='$email'
        WHERE id='$id'
    ");

    header("Location: users.php");
    exit();
}

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

$result = mysqli_query($conn,"
    SELECT *
    FROM students
    WHERE
        student_id LIKE '%$search%'
        OR fullname LIKE '%$search%'
        OR course LIKE '%$search%'
        OR year_level LIKE '%$search%'
    ORDER BY fullname ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Users Management</title>

<link rel="stylesheet" href="admin.css">

</head>

<body class="users-page">

<header class="header">

    <img src="logo.png" alt="Logo" class="logo">

    <div class="header-title">
        SCHOOL DOCUMENT<br>
        REQUEST SYSTEM
    </div>

</header>

<div class="sidebar">

    <ul>
        <li><a href="admindashboard.php">Dashboard</a></li>
        <li><a href="adminrequests.php">Request</a></li>
        <li><a href="adminpayments.php">Payments</a></li>
        <li><a href="admindocuments.php">Documents</a></li>
        <li><a href="adminreports.php">Reports</a></li>
        <li class="active"><a href="adminusers.php">Users</a></li>
        <li><a href="adminsettings.php">Settings</a></li>
        <li><a href="adminlogout.php">Logout</a></li>
    </ul>

</div>

<div class="main-content">

    <h1 class="page-title">🎓 Student Management</h1>

    <div class="management-grid">

        <div class="card management-card">

            <h2 class="card-title">👨‍🎓 Add Student</h2>

            <form method="POST" class="student-form">

                <input type="text"
                name="student_id"
                placeholder="Student ID (24-001)"
                required>

                <input type="text"
                name="fullname"
                placeholder="Full Name"
                required>

                <input type="text"
                name="course"
                placeholder="Course"
                required>

                <select name="year_level">
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>

                <input type="email"
                name="email"
                placeholder="Email">

                <button
                type="submit"
                name="add_student"
                class="primary-btn">

                    Add Student

                </button>

            </form>

        </div>

        <div class="card management-card">

            <h2 class="card-title">🔍 Search Student</h2>

            <form method="GET" class="search-form">

                <input type="text"
                name="search"
                placeholder="Search ID, Name, Course"
                value="<?php echo $search; ?>">

                <button
                type="submit"
                class="primary-btn">

                    Search Student

                </button>

            </form>

        </div>

        <?php
        if(isset($_GET['edit'])){

            $id = intval($_GET['edit']);

            $edit = mysqli_query(
                $conn,
                "SELECT * FROM students WHERE id='$id'"
            );

            $data = mysqli_fetch_assoc($edit);
        ?>

        <div class="card management-card">

            <h2 class="card-title">✏️ Edit Student</h2>

            <form method="POST" class="edit-form">

                <input type="hidden"
                name="id"
                value="<?php echo $data['id']; ?>">

                <input type="text"
                name="student_id"
                value="<?php echo $data['student_id']; ?>"
                required>

                <input type="text"
                name="fullname"
                value="<?php echo $data['fullname']; ?>"
                required>

                <input type="text"
                name="course"
                value="<?php echo $data['course']; ?>"
                required>

                <input type="text"
                name="year_level"
                value="<?php echo $data['year_level']; ?>"
                required>

                <input type="email"
                name="email"
                value="<?php echo $data['email']; ?>">

                <button
                type="submit"
                name="update_student"
                class="primary-btn">

                    Update Student

                </button>

            </form>

        </div>

        <?php } ?>

    </div>

    <div class="card">

        <h2 class="card-title">📚 Student List</h2>

        <div class="table-wrapper">

            <table class="student-table">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Email</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($result)){ ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['student_id']; ?></td>

                        <td><?php echo $row['fullname']; ?></td>

                        <td><?php echo $row['course']; ?></td>

                        <td><?php echo $row['year_level']; ?></td>

                        <td><?php echo $row['email']; ?></td>

                        <td>

                            <a
                            href="adminusers.php?edit=<?php echo $row['id']; ?>"
                            class="edit-btn">

                                Edit

                            </a>

                            <a
                            href="adminusers.php?delete=<?php echo $row['id']; ?>"
                            class="delete-btn"
                            onclick="return confirm('Delete this student?')">

                                Delete

                            </a>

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