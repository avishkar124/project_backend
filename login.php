<?php
session_start();
include("db.php");

$email = trim($_POST['email']);
$password = trim($_POST['password']);

//  select admin

/* ---------- CHECK OFFICER LOGIN ---------- */

$officer_query = "SELECT * FROM officers WHERE email = $1";
$officer_result = pg_query_params($conn, $officer_query, array($email));

if ($officer_result && pg_num_rows($officer_result) == 1) {

    $officer = pg_fetch_assoc($officer_result);

    if (password_verify($password, $officer['password'])) {

        $_SESSION['officer_id'] = $officer['o_id'];
        $_SESSION['officer_name'] = $officer['name'];
        $_SESSION['officer_email'] = $officer['email'];

        header("Location: officer_dashboard.php");
        exit();
    }
}

/* ---------- CHECK ADMIN LOGIN ---------- */

$admin_query = "SELECT * FROM admin WHERE a_email = $1";
$admin_result = pg_query_params($conn, $admin_query,array($email));

if($admin_result && pg_num_rows($admin_result) == 1){

    $admin = pg_fetch_assoc($admin_result);

    if($password == $admin['a_pass']){

        $_SESSION['admin_id'] = $admin['a_id'];
        $_SESSION['admin_name'] = $admin['a_name'];
        $_SESSION['admin_email'] = $admin['a_email'];

        header("Location: admin_dashboard.php");
        exit();
    }
}

// Select user using email
$query = "SELECT id, name, email, password, role FROM users WHERE email = $1";
$result = pg_query_params($conn, $query, array($email));

if ($result && pg_num_rows($result) == 1) {

    $row = pg_fetch_assoc($result);

    // Verify hashed password
    if (password_verify($password, $row['password'])) {

        // Store session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['role'] = $row['role'];
        
        

        // Redirect based on role
        if ($row['role'] == 'admin') {
            header("Location: admin_dashboard.php");
            
        } elseif ($row['role'] == 'officer') {
            header("Location: officer_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();

    } else {
        echo "<script>alert('Invalid password'); window.location.href='login.html';</script>";
    }

} else {
    echo "<script>alert('User not found'); window.location.href='login.html';</script>";
}
?>
