<?php
session_start();
include_once("../config.php");

// Admin check
if(!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin'){
    header("Location: ../login.php");
    exit();
}

// Get staff ID
if(!isset($_GET['id'])){
    die("Staff ID not provided.");
}
$staffID = intval($_GET['id']);

// Handle form submission
if(isset($_POST['update'])){
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // Call stored procedure to update staff
    $updateStmt = sqlsrv_query(
        $conn,
        "{CALL UpdateStaff(?, ?, ?, ?, ?)}",
        [$staffID, $username, $fullname, $email, $role]
    );

    if(!$updateStmt){
        die("Error updating staff: " . print_r(sqlsrv_errors(), true));
    }

    header("Location: view_staff.php");
    exit();
}

// Fetch staff details for form
$fetchStmt = sqlsrv_query($conn, "{CALL GetStaffByID(?)}", [$staffID]);
if(!$fetchStmt){
    die("Error fetching staff: " . print_r(sqlsrv_errors(), true));
}

$staff = sqlsrv_fetch_array($fetchStmt, SQLSRV_FETCH_ASSOC);
if(!$staff){
    die("Staff not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Staff</title>
</head>
<body>
<div class="container">
    <h2>Edit Staff Details</h2>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($staff['Username']) ?>" required><br><br>

        <label>Full Name:</label><br>
        <input type="text" name="fullname" value="<?= htmlspecialchars($staff['FullName']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($staff['Email']) ?>" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="Admin" <?= $staff['Role']=="Admin"?"selected":"" ?>>Admin</option>
            <option value="MeterReader" <?= $staff['Role']=="MeterReader"?"selected":"" ?>>Meter Reader</option>
            <option value="BillingClerk" <?= $staff['Role']=="BillingClerk"?"selected":"" ?>>Billing Clerk</option>
        </select><br><br>

        <button type="submit" name="update">Update</button>
    </form>
    <br>
    <a href="view_staff.php">Back to Staff List</a>
</div>
</body>
</html>
