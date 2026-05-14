<?php

session_start();
include("config/db.php");

$error = "";

// ✅ Handle GET error FIRST
if (isset($_GET['error'])) {

    if ($_GET['error'] == "empty") {
        $error = "All fields are required!";
    }

    if ($_GET['error'] == "password") {
        $error = "Password must be at least 6 characters!";
    }

    if ($_GET['error'] == "login") {
        $error = "Invalid email or password!";
    }
}



if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        header("Location: index.php?error=empty");
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: index.php?error=password");
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['firstname'] . " " . $user['lastname'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        header("Location: index.php?error=login");
        exit();
    }
}
?>



<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets//css//login.css">
    <title>Login</title>
</head>

<body>

    <div class="main">

        <!-- LEFT SIDE -->
        <div class="left">
            <h1>User Feedback</h1>
            <p>Manage users, feedback, and admin control in one place.</p>
        </div>

        <!-- RIGHT SIDE -->
        <div class="right">
            <form method="post">
                <h2>Welcome Back 👋</h2>

                <?php if ($error): ?>
                    <p style="color:red; text-align:center;">
                        <?php echo $error; ?>
                    </p>
                <?php endif; ?>

                <input type="email" name="email" placeholder="Email Address">
                <input type="password" name="password" placeholder="Password">

                <button name="login">Login</button>

                <a href="index.php">Create new account</a>
            </form>
        </div>

    </div>

</body>

</html>