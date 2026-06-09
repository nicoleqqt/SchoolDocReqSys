<?php

session_start();

if (!isset($_SESSION['admin_id']))
{
    header("Location: adminlogin.php");
    exit();
}

include "db.php";

if(isset($_POST['add_document'])){

    $document_name = $_POST['document_name'];
    $amount = $_POST['amount'];

    mysqli_query(
        $conn,
        "INSERT INTO documents
        (document_name,amount)
        VALUES
        ('$document_name','$amount')"
    );
}

if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM documents
        WHERE id='$id'"
    );
}

if(isset($_POST['update_document'])){

    $id = $_POST['id'];

    $document_name =
    $_POST['document_name'];

    $amount =
    $_POST['amount'];

    mysqli_query(
        $conn,
        "UPDATE documents
        SET
        document_name='$document_name',
        amount='$amount'
        WHERE id='$id'"
    );
}

$result =
mysqli_query(
$conn,
"SELECT *
FROM documents
ORDER BY document_name ASC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Documents Management</title>

<link rel="stylesheet" href="admin.css">

</head>

<body class="documents-page">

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

        <li><a href="admindashboard.php">Dashboard</a></li>
        <li><a href="adminrequests.php">Request</a></li>
        <li><a href="adminpayments.php">Payments</a></li>
        <li class="active">
            <a href="admindocuments.php">
            Documents
            </a>
        </li>
        <li><a href="adminreports.php">Reports</a></li>
        <li><a href="adminusers.php">Users</a></li>
        <li><a href="adminsettings.php">Settings</a></li>
        <li><a href="adminlogout.php">Logout</a></li>

    </ul>

</div>

<div class="main-content">

    <h1 class="page-title">
        📄 Documents Management
    </h1>

    <div class="card">

        <h2 class="card-title">
            ➕ Add Document
        </h2>

        <form method="POST"
        class="document-form">

            <input
            type="text"
            name="document_name"
            placeholder="Document Name"
            required>

            <input
            type="number"
            step="0.01"
            name="amount"
            placeholder="Amount"
            required>

            <button
            type="submit"
            name="add_document"
            class="primary-btn">

            Add Document

            </button>

        </form>

    </div>

    <?php

    if(isset($_GET['edit'])){

        $id = intval($_GET['edit']);

        $edit =
        mysqli_query(
        $conn,
        "SELECT *
        FROM documents
        WHERE id='$id'"
        );

        $data =
        mysqli_fetch_assoc($edit);

    ?>

    <div class="card">

        <h2 class="card-title">
            ✏️ Edit Document
        </h2>

        <form method="POST"
        class="document-form">

            <input
            type="hidden"
            name="id"
            value="<?php echo $data['id']; ?>">

            <input
            type="text"
            name="document_name"
            value="<?php echo $data['document_name']; ?>"
            required>

            <input
            type="number"
            step="0.01"
            name="amount"
            value="<?php echo $data['amount']; ?>"
            required>

            <button
            type="submit"
            name="update_document"
            class="primary-btn">

            Update Document

            </button>

        </form>

    </div>

    <?php } ?>

    <div class="card">

        <h2 class="card-title">
            📚 Available Documents
        </h2>

        <div class="table-wrapper">

            <table class="document-table">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Document Name</th>
                        <th>Amount</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                while(
                $row=
                mysqli_fetch_assoc($result)
                ){
                ?>

                <tr>

                    <td>
                    <?php echo $row['id']; ?>
                    </td>

                    <td>
                    <?php echo $row['document_name']; ?>
                    </td>

                    <td>
                    ₱<?php echo $row['amount']; ?>
                    </td>

                    <td>

                        <a
                        href="admindocuments.php?edit=<?php echo $row['id']; ?>"
                        class="edit-btn">

                        Edit

                        </a>

                        <a
                        href="admindocuments.php?delete=<?php echo $row['id']; ?>"
                        class="delete-btn"
                        onclick="return confirm('Delete document?')">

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