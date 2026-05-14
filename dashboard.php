<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role']!='user'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="assets/css/dashboard.css">
<title>User Dashboard</title>
</head>

<body>

<div class="main">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Dashboard</h2>
        <p><?php echo $_SESSION['user']; ?></p>

        <a href="user_form.php">Submit Data</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h1>Welcome 👋</h1>
        <p>Manage your submissions and interact with the system.</p>

        <div class="card">
            <h3>Submit Feedback</h3>
            <p>Send your feedback or data to admin panel.</p>
            <a href="user_form.php">Go to Form →</a>
        </div>

    </div>

</div>

</body>
</html>