<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $type = $_POST['type'];
    $description = trim($_POST['description']);
    $date = $_POST['incident_date'];

    if (strlen($title) < 5) {
        $error = "Complaint title must be at least 5 characters.";
    }
    elseif (strlen($description) < 20) {
        $error = "Description must be at least 20 characters.";
    }
    elseif (strtotime($date) > time()) {
        $error = "Future date not allowed.";
    }
    else {

        $uploadedFiles = [];

        if (!empty($_FILES['evidence']['name'][0])) {

            $allowed = ['jpg','jpeg','png','pdf','mp4','mov','avi'];

            foreach ($_FILES['evidence']['name'] as $key => $fileName) {

                $tmpName = $_FILES['evidence']['tmp_name'][$key];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if (in_array($fileExt, $allowed)) {

                    $newFileName = uniqid() . "_" . basename($fileName);
                    $destination = "uploads/" . $newFileName;

                    move_uploaded_file($tmpName, $destination);
                    $uploadedFiles[] = $newFileName;

                } else {
                    $error = "Invalid file type uploaded.";
                    break;
                }
            }
        }

        if (empty($error)) {

            $evidenceString = implode(",", $uploadedFiles);

            $query = "INSERT INTO complaints 
                      (user_id, title, type, description, incident_date, evidence, status)
                      VALUES ($1, $2, $3, $4, $5, $6, 'Pending')";

            $result = pg_query_params($conn, $query, 
                array($user_id, $title, $type, $description, $date, $evidenceString));

            if ($result) {
                $message = "Complaint registered successfully!";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Complaint</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

    body {
        font-family: Arial;
        background: linear-gradient(rgba(11,60,93,0.85), rgba(11,60,93,0.85)),
                    url("cyber3.jpg");
        background-size: cover;
        background-position: center;
        margin: 0;
    }

    header {
        padding: 15px 40px;
    }

    .logo-container {
        display: flex;
        align-items: center;
        color: white;
    }

    .logo {
        width: 55px;
        height: 55px;
        margin-right: 12px;
    }

    header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: bold;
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



    .container {
        width: 720px;
        margin: 60px auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    }

    .container h2 {
        text-align: center;
        color: #0b3c5d;
        margin-bottom: 25px;
    }

    label {
        font-weight: bold;
        margin-top: 12px;
        display: block;
        color: #333;
    }

    input, select, textarea {
        width: 100%;
        padding: 11px;
        margin-top: 6px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        transition: 0.3s;
        box-sizing: border-box;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #0b3c5d;
        outline: none;
        box-shadow: 0 0 4px rgba(11,60,93,0.3);
    }

    textarea {
        resize: none;
    }

    small {
        color: gray;
        font-size: 12px;
    }

    button {
        margin-top: 22px;
        width: 100%;
        padding: 12px;
        background: linear-gradient(to right, #dc3545, #c82333);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: 0.3s;
    }

    button:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.2);
    }

    @media (max-width: 520px) {
        .container {
            width: 92%;
            margin: 20px auto;
        }
    }

    </style>
</head>

<body>

<header style="display:flex; justify-content: space-between; align-items:center;">
        <div class="logo-container">
        <img src="logoW.png.png" alt="Logo" class="logo">
        <h2>Cyber Crime Portal</h2>
    </div>

    <button onclick="window.location.href='dashboard.php'" class="home-btn">
        Home
    </button>
</header>

<div class="container">
    <h2>Cyber Crime Complaint Registration</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Complaint Title</label>
        <input type="text" name="title" required>

        <label>Type of Cyber Crime</label>
        <select name="type" required>
            <option value="">-- Select Crime Type --</option>
            <option>Phishing</option>
            <option>Online Fraud</option>
            <option>Identity Theft</option>
            <option>Cyber Bullying</option>
            <option>Hacking</option>
        </select>

        <label>Incident Description</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Date of Incident</label>
        <input type="date" name="incident_date" required>
        
        <label>Upload Evidence</label>
	<input type="file" 
       name="evidence[]" 
       multiple 
       accept=".jpg,.jpeg,.png,.pdf,.mp4,.mov,.avi">

        <?php if (!empty($error)) { ?>
            <div style="color:red; margin-top:10px;">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <?php if (!empty($message)) { ?>
            <div style="color:green; margin-top:10px;">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <button type="submit">Submit Complaint</button>

    </form>
</div>
</body>
</html>
