<?php
session_start();
include("../config/db.php");

if(isset($_POST['submit'])){
    $name = $_SESSION['user'];
    $message = $_POST['message'];

    if(empty($message)){
        header("Location: ../user_form.php?error=empty");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO submissions(user_name,message) VALUES(?,?)");
    $stmt->execute([$name,$message]);

    // ✅ SUCCESS MESSAGE
    header("Location: ../user_form.php?success=1");
    exit();
}
?>