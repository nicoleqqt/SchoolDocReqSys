<?php
session_start();

session_unset();
session_destroy();

header("Location: adminlogin.php");
exit();
?>

<!DOCTYPE html>
<html>
<head>
<title>Logout</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="logout-box">

<h2>Are you sure you want to logout?</h2>

<div class="buttons">

<a href="logout.php" class="btn-yes">
Yes, Logout
</a>

<a href="dashboard.php" class="btn-no">
No
</a>

</div>

</div>

</body>
</html>