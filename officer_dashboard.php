<?php
session_start();
include("db.php");

if (!isset($_SESSION['officer_id'])) {
    header("Location: login.html");
    exit();
}

$officer_id = $_SESSION['officer_id'];
$message = "";
$error = "";

/* UPDATE COMPLAINT STATUS */
if (isset($_POST['update_status'])) {
    $c_id = $_POST['c_id'];
    $status = trim($_POST['status']);

    if ($status == "") {
        $error = "Please select status.";
    } else {
        $update_query = "UPDATE complaints 
                         SET status = $1 
                         WHERE c_id = $2 AND assigned_officer_id = $3";
        $update_result = pg_query_params($conn, $update_query, array($status, $c_id, $officer_id));

        if ($update_result) {
            $message = "Complaint status updated successfully.";
        } else {
            $error = "Failed to update status.";
        }
    }
}

$query = "SELECT c_id, title, status 
          FROM complaints 
          WHERE assigned_officer_id = $1
          ORDER BY c_id DESC";

$result = pg_query_params($conn, $query, array($officer_id));
?>






<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Officer Dashboard | Cyber Crime Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* GLOBAL BACKGROUND */
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    margin: 0;
    min-height: 100vh;

    /* Single smooth background layer */
    background-image: linear-gradient(rgba(11,60,93,0.92), rgba(11,60,93,0.92)),
                      url("cyber3.jpg");

    background-size: cover;        /* always fill screen */
    background-position: center;   /* keep image centered */
    background-repeat: no-repeat;  /* prevent tiling */
    background-attachment: fixed;  /* optional parallax effect */
}

/* HEADER */
header {
    background: rgba(11, 60, 93, 0.95);
    backdrop-filter: blur(6px);
    color: white;
    padding: 12px 22px;   /* increased a bit */
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 12px rgba(0,0,0,0.25);
}

.logo {
    width: 50px;   /* slightly bigger logo */
    height: 50px;
    margin-right: 8px;
}

header h2 {
    font-size: 20px;   /* slightly bigger text */
    margin: 0;
}

header button {
    padding: 6px 14px;
    font-size: 13px;
    border-radius: 16px;
}
.logo-container {
    display: flex;
    align-items: center;
}

header button:hover {
    background: #c82333;
    transform: translateY(-2px);
}

/* CONTAINER CARD */
.container {
    width: 92%;
    margin: 40px auto;
    background: rgba(255,255,255,0.95);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.25);
}

/* HEADING */
.container h3 {
    text-align: center;
    color: #0b3c5d;
    margin-bottom: 20px;
    position: relative;
}

.container h3::after {
    content: "";
    display: block;
    width: 70px;
    height: 3px;
    background: #ffc107;
    margin: 8px auto 0;
    border-radius: 2px;
}
/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
}

/* HEADER CELLS */
th {
    background: #0b3c5d;
    color: white;
    padding: 14px 10px;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;

    text-align: center;        /* horizontal center */
    vertical-align: middle;    /* vertical center */
    border-right: 2px solid #ffffff33;
}

th:last-child {
    border-right: none;
}

/* DATA CELLS */
td {
    padding: 14px 10px;
    border-bottom: 1px solid #eee;
    font-size: 14px;

    text-align: center;        /* horizontal center */
    vertical-align: middle;    /* vertical center */
}

/* STRIPED ROWS */
tr:nth-child(even) {
    background: #f8fbff;
}

tr:hover {
    background: #eaf4ff;
}

/* STATUS TEXT STYLE */
td:nth-child(3) {
    font-weight: 600;
    color: #0b3c5d;
}

/* DROPDOWN CENTER */
td select {
    display: block;
    margin: auto;
}

/* DROPDOWN */
select {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 13px;
    cursor: pointer;
    transition: 0.3s;
}

select:focus {
    border-color: #328cc1;
    outline: none;
    box-shadow: 0 0 6px rgba(50,140,193,0.6);
}
</style>
</head>

<body>

<header>
<div class="logo-container">
    <img src="logoW.png.png" alt="Logo" class="logo">
    <h2>Cyber Crime Portal</h2>
</div>
<button onclick="window.location.href='logout.php'">Logout</button>
</header>

<div class="container">
<h3>Assigned Complaints</h3>
<?php if ($message != "") { ?>
    <div style="background:#d4edda;color:#155724;padding:10px 14px;border-radius:8px;margin-bottom:15px;">
        <?php echo $message; ?>
    </div>
<?php } ?>

<?php if ($error != "") { ?>
    <div style="background:#f8d7da;color:#721c24;padding:10px 14px;border-radius:8px;margin-bottom:15px;">
        <?php echo $error; ?>
    </div>
<?php } ?>
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Status</th>
    <th>Update Status</th>
</tr>
</thead>
<tbody>
<?php
if ($result && pg_num_rows($result) > 0) {
    while ($row = pg_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['c_id']; ?></td>
    <td><?php echo htmlspecialchars($row['title']); ?></td>
    <td><?php echo htmlspecialchars($row['status']); ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="c_id" value="<?php echo $row['c_id']; ?>">
            <select name="status" required>
                <option value="">Select</option>
                <option value="Under Review">Under Review</option>
                <option value="Resolved">Resolved</option>
            </select>
            <button type="submit" name="update_status">Update</button>
        </form>
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='4'>No assigned complaints found</td></tr>";
}
?>
</tbody>
</table>
</div>


</body>
</html>
