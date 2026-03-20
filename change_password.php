<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = "";

/* HANDLE FORM SUBMISSION */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch current password from DB
    $query = "SELECT password FROM users WHERE id = $1";
    $result = pg_query_params($conn, $query, array($user_id));
    $user = pg_fetch_assoc($result);

    if (!$user) {
        $error = "User not found.";
    }
    elseif (!password_verify($old_password, $user['password'])) {
        $error = "Old password is incorrect.";
    }
    elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters.";
    }
    elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    }
    else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update_query = "UPDATE users SET password = $1 WHERE id = $2";
        pg_query_params($conn, $update_query, 
            array($hashed_password, $user_id));

        header("Location: profile.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password</title>

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:'Segoe UI',Tahoma,sans-serif;
}

body{ background:#f4f6f9; }

/* HEADER */
header{
    background:linear-gradient(to right,#0b3c5d,#328cc1);
    color:white;
    padding:12px 20px;
    display:flex;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.2);
}

.logo-container{ display:flex; align-items:center; }
.logo{ width:50px; height:50px; margin-right:10px; }

/* TITLE */
.page-title{
    text-align:center;
    margin-top:40px;
    margin-bottom:90px;
    color:#0b3c5d;
    font-size:26px;
    font-weight:bold;
}

/* CARD */
.container{
    max-width:650px;
    background:white;
    margin:0 auto 50px;
    padding:90px 30px 30px;
    border-radius:16px;
    box-shadow:0 8px 24px rgba(0,0,0,0.08);
    position:relative;
}

/* AVATAR */
.avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:#eaf2fb;
    display:flex;
    align-items:center;
    justify-content:center;
    position:absolute;
    top:-60px;
    left:50%;
    transform:translateX(-50%);
    border:6px solid white;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}
.avatar img{ width:70px; }

.user-name{
    text-align:center;
    margin-bottom:25px;
    color:#0b3c5d;
    font-size:22px;
    font-weight:bold;
}

/* INFO BOX */
.info-box{
    background:#f7f9fc;
    padding:14px;
    border-radius:8px;
    margin-bottom:15px;
}

.label{
    font-size:13px;
    color:#777;
    font-weight:bold;
}

.password-box{
    position:relative;
}

.password-box input{
    width:100%;
    padding:10px;
    padding-right:40px;
    margin-top:6px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

.eye-icon{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    font-size:16px;
    color:#555;
}

.error{
    color:red;
    font-size:12px;
    margin-top:4px;
}

/* BUTTONS */
.btn-group{ text-align:center; margin-top:25px; }

button{
    padding:10px 20px;
    margin:8px 6px 0;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    transition:0.3s;
}

.save-btn{ background:#28a745; color:white; }
.cancel-btn{ background:#dc3545; color:white; }

button:hover{
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}
</style>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="logoW.png.png" alt="Logo" class="logo">
        <h2>Cyber Crime Portal</h2>
    </div>
</header>

<h2 class="page-title">Change Password</h2>

<div class="container">

    <div class="avatar">
        <img src="https://img.icons8.com/color/96/lock--v1.png" alt="Lock">
    </div>

    <h3 class="user-name">Update Your Password</h3>

    <!-- OLD PASSWORD -->
    <form method="POST">

<div class="info-box">
    <div class="label">Old Password</div>
    <div class="password-box">
        <input type="password" name="old_password" required>
    </div>
</div>

<div class="info-box">
    <div class="label">New Password</div>
    <div class="password-box">
        <input type="password" name="new_password" required>
    </div>
</div>

<div class="info-box">
    <div class="label">Confirm Password</div>
    <div class="password-box">
        <input type="password" name="confirm_password" required>
    </div>
</div>

<?php if (!empty($error)) { ?>
    <div style="color:red; text-align:center; margin-top:10px;">
        <?php echo $error; ?>
    </div>
<?php } ?>

<div class="btn-group">
    <button type="submit" class="save-btn">Save Password</button>
    <button type="button" class="cancel-btn"
        onclick="location.href='profile.php'">Cancel</button>
</div>

</form>
</div>


</body>
</html>
