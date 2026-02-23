<?php
session_start();
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// ✅ Password match check
if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match'); window.location.href='register.html';</script>";
    exit();
}

// ✅ Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// ✅ Check if email exists
$check = pg_query_params($conn, "SELECT * FROM users WHERE email=$1", array($email));

if (pg_num_rows($check) > 0) {
    echo "<script>alert('Email already registered'); window.location.href='register.html';</script>";
    exit();
}

// ✅ Insert user
$query = "INSERT INTO users (name, email, mob_no, password) VALUES ($1, $2, $3, $4)";
$result = pg_query_params($conn, $query, array($name, $email, $mobile, $hashed_password));

if ($result) {
    echo "<script>alert('Registration successful'); window.location.href='index.html';</script>";
} else {
    echo pg_last_error($conn);
}
?>
