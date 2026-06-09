<?php
ob_start();
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}

include("config.php");

function generateQueueNumber($conn)
{
    $year = date("Y");

    $query = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM requests");
    $row = mysqli_fetch_assoc($query);

    $next = ($row['max_id'] ?? 0) + 1;

    return "QN-" . $year . "-" . str_pad($next, 4, "0", STR_PAD_LEFT);
}

if (isset($_POST['submit'])) {

    if (!isset($_POST['document'])) {
        echo "<script>
                alert('Please select at least one document.');
                window.location='request-document.php';
              </script>";
        exit();
    }

    if (count($_POST['document']) > 3) {
        echo "<script>
                alert('Maximum of 3 documents only.');
                window.location='request-document.php';
              </script>";
        exit();
    }

    $student_id = $_SESSION['student_id'];
    $documents = [];
    $paymentRequired = false;

    foreach ($_POST['document'] as $document) {

        $amount = 0;
        $status = "Pending";

        if ($document == "Certificate of Enrollment") {

            $amount = 30;
            $status = "For Payment";

        } elseif ($document == "Certificate of Grades") {

            $check = mysqli_query(
                $conn,
                "SELECT COUNT(*) AS total
                 FROM requests
                 WHERE student_id='$student_id'
                 AND document_name='Certificate of Grades'"
            );

            $row = mysqli_fetch_assoc($check);

            if ($row['total'] > 0) {
                $amount = 30;
                $status = "For Payment";
            }
        }

        if ($amount > 0) {
            $paymentRequired = true;
        }

        $documents[] = [
            'document' => $document,
            'amount' => $amount,
            'status' => $status
        ];
    }

    $_SESSION['request_docs'] = $documents;
    $_SESSION['queue_number'] = generateQueueNumber($conn);
    $_SESSION['payment_required'] = $paymentRequired;

    if ($paymentRequired) {
        header("Location: request-document.php?payment=1");
    } else {
        header("Location: request-document.php?save=1");
    }

    exit();
}

if (isset($_POST['proceed'])) {

    header("Location: request-document.php?save=1");
    exit();
}


if (isset($_GET['save'])) {

    if (!empty($_SESSION['request_docs'])) {

        $student_id = $_SESSION['student_id'];
        $queue = $_SESSION['queue_number'];

        foreach ($_SESSION['request_docs'] as $doc) {

            $stmt = $conn->prepare("
                INSERT INTO requests
                (queue_number, student_id, document_name, amount, status)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "sssds",
                $queue,
                $student_id,
                $doc['document'],
                $doc['amount'],
                $doc['status']
            );

            if (!$stmt->execute()) {
                die("Database Error: " . $stmt->error);
            }
        }

        $_SESSION['last_docs'] = $_SESSION['request_docs'];
        $_SESSION['last_queue'] = $_SESSION['queue_number'];

        unset($_SESSION['request_docs']);
        unset($_SESSION['queue_number']);
        unset($_SESSION['payment_required']);

        header("Location: request-document.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Document</title>
    <link rel="stylesheet" href="student.css">
</head>

<body>

<div class="dashboard-container">

    <div class="top-header">
        <div class="logo-section">
            <img src="logo.png" class="header-logo" alt="Logo">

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
        <a href="studentrequest-document.php" class="active">Request Document</a>
        <a href="studentmy-requests.php">My Requests</a>
        <a href="studentdownload.php">Downloads</a>
        <a href="studentprofile.php">Profile</a>
        <a href="studentlogout.php">Logout</a>
    </div>

<div class="request-container">

<?php if (isset($_GET['payment'])): ?>

<h2>Payment Required</h2>

<div class="table-container">

    <div class="payment-alert">
        <strong>Payment Required</strong><br>
        This payment is only required for documents with processing fees.
        Please review the amount below and click Proceed to continue your request.
    </div>

    <table>
        <thead>
            <tr>
                <th>Document</th>
                <th>Amount</th>
            </tr>
        </thead>

        <tbody>

        <?php if (!empty($_SESSION['request_docs']) && is_array($_SESSION['request_docs'])): ?>

            <?php foreach ($_SESSION['request_docs'] as $doc): ?>

                <?php if (($doc['amount'] ?? 0) > 0): ?>
                <tr>
                    <td><?= htmlspecialchars($doc['document']) ?></td>
                    <td>₱<?= number_format($doc['amount'], 2) ?></td>
                </tr>
                <?php endif; ?>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>
    </table>

    <div class="queue-card">

        <h3>Queue Number</h3>

        <div class="queue-number">
            <?php echo $_SESSION['queue_number']; ?>
        </div>

    </div>

    <div class="payment-btn-container">

        <form method="POST">

            <button type="submit"
                    name="proceed"
                    class="submit-btn">

                Proceed

            </button>

        </form>

    </div>

</div>

<?php elseif (isset($_GET['success'])): ?>

    <h2>Request Submitted</h2>

    <div class="table-container">

        <p>
            Queue Number:
            <strong>
                <?php
                    $latest = mysqli_query(
                    $conn,
                    "SELECT queue_number
                     FROM requests
                     WHERE student_id='{$_SESSION['student_id']}'
                     ORDER BY id DESC
                     LIMIT 1"
                    );

                    $queueRow = mysqli_fetch_assoc($latest);

                    echo $queueRow['queue_number'] ?? 'N/A';
                    ?>
            </strong>
        </p>

        <h3>Requested Documents</h3>

            <table>
                <thead>
                    <tr>
                        <th style="text-align:center;">
                            Requested Document
                        </th>
                    </tr>
                </thead>

                <tbody>

            <?php

            $docs = mysqli_query(
                $conn,
                "SELECT document_name
                FROM requests
                WHERE queue_number = (
                    SELECT queue_number
                    FROM requests
                    WHERE student_id='{$_SESSION['student_id']}'
                    ORDER BY id DESC
                    LIMIT 1
                )"
            );

            if(mysqli_num_rows($docs) > 0){

                while($doc = mysqli_fetch_assoc($docs)){
            ?>

            <tr>
                <td style="text-align:center;">
                    <?php echo $doc['document_name']; ?>
                </td>
            </tr>

            <?php
                }
            }else{
            ?>

            <tr>
                <td style="text-align:center;">
                    No request data found.
                </td>
            </tr>

            <?php } ?>

                </tbody>
            </table>

            

            </tbody>
        </table>

        <br>

            <div class="success-buttons">

            <a href="my-requests.php">
                <button class="submit-btn">
                    View My Request
                </button>
            </a>

            <a href="studentdashboard.php">
                <button class="submit-btn">
                    Back to Dashboard
                </button>
            </a>

                </div>

    </div>

<?php else: ?>

    <h2>Request Documents</h2>

    <form method="POST">

        <div class="document-list">

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Certificate of Grades">
                <span>Certificate of Grades (1st Free, Next ₱30)</span>
            </label>

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Transcript of Records">
                <span>Transcript of Records (TOR)</span>
            </label>

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Certificate of Enrollment">
                <span>Certificate of Enrollment (₱30)</span>
            </label>

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Certificate of Good Moral Character">
                <span>Certificate of Good Moral Character</span>
            </label>

         
            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Certificate of Engagement">
                <span>Certificate of Engagement</span>
            </label>


            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Honorable Dismissal">
                <span>Honorable Dismissal</span>
            </label>

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Certificate of Good Standing">
                <span>Certificate of Good Standing</span>
            </label>

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Certified True Copy">
                <span>Certified True Copy (CTC)</span>
            </label>

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Registration Form">
                <span>Registration Form</span>
            </label>

            <label class="doc-card">
                <input type="checkbox" name="document[]" value="Certified True Copy">
                <span>Clearance Form</span>
            </label>

        </div>

        <div class="submit-area">
            <button type="submit" name="submit" class="submit-btn">
                Submit Request
            </button>
        </div>

    </form>

<?php endif; ?>

</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('input[name="document[]"]');

    checkboxes.forEach(box => {
        box.addEventListener('change', function () {

            const checked = document.querySelectorAll('input[name="document[]"]:checked');

            if (checked.length >= 3) {
                checkboxes.forEach(cb => {
                    if (!cb.checked) cb.disabled = true;
                });
            } else {
                checkboxes.forEach(cb => cb.disabled = false);
            }

        });
    });

});
</script>

</body>
</html>