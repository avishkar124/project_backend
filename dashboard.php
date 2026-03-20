<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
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

/* MAIN CONTENT */
.content {
    padding: 30px;
}

.content h2 {
    color: white;
    margin-bottom: 8px;
}

.content p {
    margin-bottom: 25px;
    color: white;
}

/* CLICKABLE CARD LINK */
.card-link {
    text-decoration: none;
}

/* DASHBOARD CARDS */
.section {
    background: white;
    padding: 22px;
    border-radius: 14px;
    margin-bottom: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: 0.3s;
    border-left: 5px solid #328cc1;
    cursor: pointer;
}

.section:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

.section p {
    color:black;
}

.section img {
    width: 90px;
    background: #f1f6fb;
    padding: 10px;
    border-radius: 12px;
}
.logout-btn {
    padding: 7px 15px;
    font-size: 12px;
    border-radius: 6px;
    background: #e45967;
    color: white;
}

.section h3 {
    color: #0b3c5d;
    margin-bottom: 6px;
}

/* FOOTER */
footer {
    background: transparent;
    color: white;
    text-align: center;
    padding: 12px;
    margin-top: 30px;
    font-size: 14px;
    
    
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
        <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
</header>

<div class="content">

    <h2>Welcome to Cyber Crime Complaint Portal</h2>
    <p>Stay informed, report cyber crimes, and protect yourself online.</p>

    <!-- Awareness -->
    <a href="awareness.html" class="card-link">
        <div class="section">
            <img src="https://img.icons8.com/color/120/cyber-security.png">
            <div>
                <h3>Cybercrime Awareness</h3>
                <p>Learn about cyber threats and prevention techniques to stay safe online.</p>
            </div>
        </div>
    </a>

    <!-- Register Complaint -->
    <a href="complaint.php" class="card-link">
        <div class="section">
            <img src="https://img.icons8.com/color/120/submit-resume.png">
            <div>
                <h3>Register Complaint</h3>
                <p>Submit cyber crime complaints with detailed description and evidence.</p>
            </div>
        </div>
    </a>

    <!-- Status -->
    <a href="status.php" class="card-link">
        <div class="section">
            <img src="https://img.icons8.com/color/120/inspection.png">
            <div>
                <h3>Complaint Status</h3>
                <p>Track your complaint progress and investigation updates in real time.</p>
            </div>
        </div>
    </a>

    <!-- Profile -->
    <a href="profile.php" class="card-link">
        <div class="section">
            <img src="https://img.icons8.com/color/120/user.png">
            <div>
                <h3>User Profile</h3>
                <p>Update your personal details and manage your account securely.</p>
            </div>
        </div>
    </a>

</div>

<footer>
© 2026 Cyber Crime Complaint Management System
</footer>

<script>
//if (localStorage.getItem("isLoggedIn") !== "true") {
  //  window.location.href = "login.html";
//}
function logout() {
    localStorage.removeItem("isLoggedIn");
    window.location.href = "login.html";
}
</script>

</body>
</html>
