<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

// Fetch user by email
$query = "SELECT * FROM users WHERE email=$1";
$result = pg_query_params($conn, $query, array($email));

if (pg_num_rows($result) == 1) {

    $user = pg_fetch_assoc($result);

    // Verify password
    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard.html");
        exit();

    } else {
        echo "<script>alert('Invalid password'); window.location.href='index.html';</script>";
    }

} else {
    echo "<script>alert('User not found'); window.location.href='index.html';</script>";
}
?>
