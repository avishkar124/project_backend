<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];


$query = "SELECT name, email, mob_no FROM users WHERE id = $1";
$result = pg_query_params($conn, $query, array($user_id));
$user = pg_fetch_assoc($result);

if (!$user) {
    echo "User not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

html, body {
    margin: 0;
    padding: 0;
    min-height: 100%;

body {
        font-family: Arial;
        background: linear-gradient(rgba(11,60,93,0.85), rgba(11,60,93,0.85)),
                    url("cyber3.jpg");
        background-size: cover;
        background-position: center;
        margin: 0;
    }

/* HEADER */
header {
    
    background: linear-gradient(90deg, #0b3c5d, #124e78);
    color: white;
    padding: 8px 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.logo-container {
    display: flex;
    align-items: center;
}

.logo {
    width: 50px;
    height: 50px;
    margin-right: 10px;
}

/* PAGE TITLE */
.page-title {
    text-align: center;
    margin-top: 40px;
    margin-bottom: 80px;
    color: #0b3c5d;
}

/* PROFILE CARD */
.container {
    max-width: 700px;
    background: white;
    margin: 0 auto 50px;
    padding: 80px 30px 30px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    position: relative;
}

/* AVATAR */
.avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: #eaf2fb;
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    top: -60px;
    left: 50%;
    transform: translateX(-50%);
    border: 6px solid white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.avatar img {
    width: 70px;
}

/* NAME */
.user-name {
    text-align: center;
    margin-bottom: 5px;
    color: #0b3c5d;
}

.user-role {
    text-align: center;
    color: #777;
    font-size: 14px;
    margin-bottom: 25px;
}

/* INFO BOX */
.info-box {
    background: #f7f9fc;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.label {
    font-size: 13px;
    color: #777;
}

.value {
    font-size: 15px;
    font-weight: 600;
    color: #333;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.portal-title {
    font-size: 18px;
    font-weight: bold;
}

.page-title {
    text-align: center;
    margin-top: 30px;
    font-size: 24px;
    font-weight: bold;
    color: white;
}

/* BUTTONS */
.btn-group {
    text-align: center;
    margin-top: 25px;
}

button {
    padding: 10px 20px;
    margin: 8px 6px 0;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
}

.edit-btn {
    background: #ffc107;
    color: black;
}

.pass-btn {
    background: #17a2b8;
    color: white;
}

.logout-btn {
    padding: 7px 15px;
    font-size: 12px;
    border-radius: 6px;
    background: #e45967;
    color: white;
}

.home-btn {
    padding: 4px 12px;
    font-size: 13px;
    background: white;
     color: #0b3c5d;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    width: auto;              /* important */
    min-width: 70px;          /* optional small fixed width */
}

.home-btn:hover {
     background: #e3f2fd;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="logoW.png.png" alt="Logo" class="logo">
        <h2>Cyber Crime Portal</h2>
    </div>
     <div>
        <button class="home-btn" onclick="location.href='dashboard.php'">Home</button>
        <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>
</header>

<h2 class="page-title">User Profile</h2>

<div class="container">

    <div class="avatar">
        <img src="https://img.icons8.com/color/96/user.png" alt="User">
    </div>

    <h3 class="user-name"><?php echo $user['name']; ?></h3>
    <p class="user-role"><b>Registered User</b></p>

    <div class="info-box">
        <div class="label">Name : </div>
        <div class="value"><?php echo $user['name']; ?></div>
    </div>

    <div class="info-box">
        <div class="label">Email : </div>
        <div class="value"><?php echo $user['email']; ?></div>
    </div>

    <div class="info-box">
        <div class="label">Mobile Number : </div>
        <div class="value"><?php echo $user['mob_no']; ?></div>
    </div>

    <div class="btn-group">
        <button class="edit-btn" onclick="location.href='edit_profile.php'">Edit Profile</button>
        <button class="pass-btn" onclick="location.href='change_password.php'">Change Password</button>
    </div>

</div>



</body>
</html>
