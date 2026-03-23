<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.html");
    exit();
}

$message = "";
$error = "";

/* ADD OFFICER */
if (isset($_POST['add_officer'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($name == "" || $email == "" || $password == "" || $confirm_password == "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password != $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $check_query = "SELECT * FROM officers WHERE email = $1";
        $check_result = pg_query_params($conn, $check_query, array($email));

        if ($check_result && pg_num_rows($check_result) > 0) {
            $error = "Officer email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_query = "INSERT INTO officers (name, email, password) VALUES ($1, $2, $3)";
            $insert_result = pg_query_params($conn, $insert_query, array($name, $email, $hashed_password));

            if ($insert_result) {
                $message = "Officer added successfully.";
            } else {
                $error = "Failed to add officer.";
            }
        }
    }
}

/* DELETE OFFICER */
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $delete_query = "DELETE FROM officers WHERE o_id = $1";
    $delete_result = pg_query_params($conn, $delete_query, array($delete_id));

    if ($delete_result) {
        header("Location: manage_officers.php");
        exit();
    } else {
        $error = "Failed to delete officer.";
    }
}

/* FETCH ALL OFFICERS */
$officers_query = "SELECT o_id, name, email FROM officers ORDER BY o_id DESC";
$officers_result = pg_query($conn, $officers_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Officers | Cyber Crime Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, sans-serif;
}

html, body {
    min-height:100%;
}

body{
    background: linear-gradient(rgba(11,60,93,0.85), rgba(11,60,93,0.85)),
                url("cyber3.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* HEADER */
header{
    background:linear-gradient(to right,#0b3c5d,#328cc1);
    color:white;
    padding:14px 24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.15);
}

.logo-container{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo{
    width:50px;
    height:50px;
}

.header-right{
    display:flex;
    gap:10px;
}

.header-btn{
    padding:7px 14px;
    border:none;
    border-radius:6px;
    background:white;
    color:#0b3c5d;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.header-btn:hover{
    background:#eaf4ff;
}

.logout-btn{
    background:#e45967;
    color:white;
}

.logout-btn:hover{
    background:#d94452;
}

/* PAGE */
.page-title{
    text-align:center;
    margin:30px 0 20px;
    color:white;
    font-size:28px;
    font-weight:700;
}

/* MAIN CONTAINER */
.wrapper{
    width:90%;
    max-width:1100px;
    margin:0 auto 40px;
}

/* CARD */
.card{
    background:white;
    border-radius:14px;
    box-shadow:0 8px 24px rgba(0,0,0,0.08);
    padding:25px;
    margin-bottom:25px;
}

.card h3{
    color:#0b3c5d;
    margin-bottom:18px;
    font-size:22px;
}

/* FORM */
.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group.full{
    grid-column:1 / -1;
}

label{
    margin-bottom:6px;
    font-weight:600;
    color:#333;
    font-size:14px;
}

input{
    padding:11px 12px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:14px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#328cc1;
    box-shadow:0 0 0 3px rgba(50,140,193,0.15);
}

.add-btn{
    margin-top:10px;
    padding:11px 20px;
    border:none;
    border-radius:8px;
    background:linear-gradient(to right,#28a745,#1f8a38);
    color:white;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.add-btn:hover{
    transform:translateY(-1px);
    box-shadow:0 6px 14px rgba(0,0,0,0.15);
}

/* MESSAGE */
.msg{
    color:green;
    font-weight:600;
    margin-bottom:15px;
}

.err{
    color:red;
    font-weight:600;
    margin-bottom:15px;
}

/* TABLE */
.table-container{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th, td{
    padding:14px 10px;
    text-align:center;
    border-bottom:1px solid #e6e6e6;
    font-size:14px;
}

th{
    background:#0b3c5d;
    color:white;
}

tr:nth-child(even){
    background:#f8fbff;
}

.delete-btn{
    display:inline-block;
    text-decoration:none;
    border:none;
    padding:7px 12px;
    border-radius:6px;
    font-size:13px;
    cursor:pointer;
    background:#dc3545;
    color:white;
    transition:0.3s;
}

.delete-btn:hover{
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(0,0,0,0.12);
}

@media (max-width:768px){
    .form-grid{
        grid-template-columns:1fr;
    }

    .page-title{
        font-size:24px;
    }

    header{
        flex-direction:column;
        gap:10px;
        align-items:flex-start;
    }

    .header-right{
        align-self:flex-end;
    }
}
</style>
</head>
<body>

<header>
    <div class="logo-container">
        <img src="logoW.png.png" alt="Logo" class="logo">
        <h2>Cyber Crime Portal</h2>
    </div>

    <div class="header-right">
        <button class="header-btn" onclick="window.location.href='admin_dashboard.php'">Dashboard</button>
        <button class="header-btn logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    </div>
</header>

<h2 class="page-title">Manage Officers</h2>

<div class="wrapper">

    <div class="card">
        <h3>Add New Officer</h3>

        <?php if ($message != "") { ?>
            <div class="msg"><?php echo $message; ?></div>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="err"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Officer Name</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>

                <div class="form-group full">
                    <button type="submit" name="add_officer" class="add-btn">Add Officer</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Officers List</h3>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Officer ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if ($officers_result && pg_num_rows($officers_result) > 0) {
                        while ($officer = pg_fetch_assoc($officers_result)) {
                            echo "<tr>
                                    <td>{$officer['o_id']}</td>
                                    <td>{$officer['name']}</td>
                                    <td>{$officer['email']}</td>
                                    <td>
                                        <a class='delete-btn' href='manage_officers.php?delete_id={$officer['o_id']}' onclick=\"return confirm('Are you sure you want to delete this officer?')\">Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No officers found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
