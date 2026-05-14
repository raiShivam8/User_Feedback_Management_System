<?php


$error = "";

if (isset($_GET['error'])) {

    if ($_GET['error'] == "email") {
        $error = "Email already registered!";
    }

    if ($_GET['error'] == "empty") {
        $error = "All fields are required!";
    }

    if ($_GET['error'] == "password") {
        $error = "Password must be at least 6 characters!";
    }
}

?>



<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="assets//css//signup.css">
</head>

<body>

    <div class="Container">
        <h1 id="headTitleFirst">User Feedback,</h1>
        <h1 id="headTitleSecond">Management System</h1>
        <form method="post" action="includes/auth.php">

            <h2>Signup</h2>

            <?php if ($error): ?>
                <p style="color:red; text-align:center;">
                    <?php echo $error; ?>
                </p>
            <?php endif; ?>

            <input type="text" name="firstname" placeholder="First Name">
            <input type="text" name="lastname" placeholder="Last Name">

            <select name="gender">
                <option value="" disabled selected>Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">

            <button name="signup">Signup</button>
            <a href="login.php">Login</a>

        </form>
    </div>

</body>

</html>