<?php
$success = "";
$error = "";

if (isset($_GET['success'])) {
    $success = "Message sent successfully!";
}

if (isset($_GET['error'])) {
    if ($_GET['error'] == "empty") {
        $error = "Message cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/user_form.css">
    <title>Submit Message</title>
</head>

<body>

    <div class="main">

        <!-- LEFT SIDE -->
        <div class="left">
            <h1>Submit Feedback</h1>
            <p>Share your thoughts or messages with the admin panel.</p>
        </div>

        <!-- RIGHT SIDE -->
        <div class="right">
            <!-- <form method="post" action="includes/save_data.php">
            <h2>Send Message ✉️</h2>

            <input type="text" name="message" placeholder="Enter your message..." required>

            <button name="submit">Submit</button>

            <a href="dashboard.php">⬅ Back to Dashboard</a>
        </form> -->

            <form method="post" action="includes/save_data.php">
                <h2>Send Message ✉️</h2>

                <!-- ✅ PUT HERE -->
                <?php if ($success): ?>
                    <div style="background:#d1fae5; color:#065f46; padding:10px; border-radius:8px; margin-bottom:10px;">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:8px; margin-bottom:10px;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- INPUT -->
                <input type="text" name="message" placeholder="Enter your message...">

                <button name="submit">Submit</button>
            </form>

        </div>

    </div>

</body>

</html>