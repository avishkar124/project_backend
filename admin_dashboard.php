<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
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
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h2{
	font-size:30px
}

.name h2{
	color:white;
	margin:10px;
	padding:15px;
	font-size:30px;
}
.logo-container {
    display: flex;
    align-items: center;
}

.logo {
    width: 75px;
    margin-right: 10px;
}

.logout-btn {
    padding: 6px 14px;
    background: white;
    color: #0b3c5d;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.logout-btn:hover {
    background: #ddd;
}

/* DASHBOARD CARDS */
.dashboard {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-top: 80px;
    flex-wrap: wrap;
}

.card {
    width: 400px;
    height: 300px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.card-icon {
    font-size: 80px;
    margin-bottom: 10px;
}

.card-title {
    font-size: 18px;
    font-weight: bold;
    color: #0b3c5d;
}
</style>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="logoW.png.png" class="logo">
        <h2>Cyber Crime Portal </h2>
    </div>

    <button class="logout-btn" onclick="logout()">Logout</button>
</header>
<div class="name">
	<h2>Welcome, <?php echo $_SESSION['admin_name']; ?></h2>
<div/>
 

<div class="dashboard">

    <!-- Manage Officers Card -->
    <div class="card" onclick="goToOfficers()">
        <div class="card-icon">👮</div>
        <div class="card-title">Manage Officers</div>
    </div>

    <!-- View Complaints Card -->
    <div class="card" onclick="goToComplaints()">
        <div class="card-icon">📄</div>
        <div class="card-title">View Complaints</div>
    </div>

</div>

<script>
function goToOfficers(){
    window.location.href = "manage_officers.html";
}

function goToComplaints(){
    window.location.href = "view_complaints.html";
}

function logout(){
    window.location.href = "logout.php";
}
</script>

</body>
</html>
