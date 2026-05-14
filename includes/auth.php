<?php
session_start();
include("../config/db.php");

// SIGNUP
if (isset($_POST['signup'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($firstname) || empty($lastname) || empty($gender) || empty($email) || empty($password)) {
    header("Location: ../index.php?error=empty");
    exit();
    }

    if (strlen($password) < 6) {
        header("Location: ../index.php?error=password");
        exit();
    }

    

    

    // check duplicate email
    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
    header("Location: ../index.php?error=email");
    exit();
}

    $password = password_hash($password, PASSWORD_DEFAULT);
    $role = "user";

    $stmt = $conn->prepare("INSERT INTO users(firstname,lastname,gender,email,password,role) VALUES(?,?,?,?,?,?)");
    $stmt->execute([$firstname,$lastname,$gender,$email,$password,$role]);

    header("Location: ../login.php");
    exit();
}

