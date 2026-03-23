<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.html");
    exit();
}

$message = "";
$error = "";

/* ASSIGN OFFICER */
if (isset($_POST['assign_officer'])) {
    $complaint_id = $_POST['complaint_id'];
    $officer_id = $_POST['officer_id'];

    if ($officer_id == "") {
        $error = "Please select an officer.";
    } else {
        $check_query = "SELECT status FROM complaints WHERE c_id = $1";
        $check_result = pg_query_params($conn, $check_query, array($complaint_id));

        if ($check_result && pg_num_rows($check_result) > 0) {
            $complaint = pg_fetch_assoc($check_result);

            if (strtolower($complaint['status']) == "pending") {
                $update_query = "UPDATE complaints 
                                 SET assigned_officer_id = $1, status = 'Assigned' 
                                 WHERE c_id = $2";
                $update_result = pg_query_params($conn, $update_query, array($officer_id, $complaint_id));

                if ($update_result) {
                    $message = "Officer assigned successfully.";
                } else {
                    $error = "Failed to assign officer.";
                }
            } else {
                $error = "Officer can be assigned only to pending complaints.";
            }
        } else {
            $error = "Complaint not found.";
        }
    }
}

/* FETCH OFFICERS */
$officers = [];
$officer_query = "SELECT o_id, name, email FROM officers ORDER BY name ASC";
$officer_result = pg_query($conn, $officer_query);

if ($officer_result) {
    while ($row = pg_fetch_assoc($officer_result)) {
        $officers[] = $row;
    }
}

/* SEARCH + FILTER */
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$status = isset($_GET['status']) ? trim($_GET['status']) : "";

$query = "SELECT c.*, o.name AS officer_name, o.email AS officer_email
          FROM complaints c
          LEFT JOIN officers o ON c.assigned_officer_id = o.o_id
          WHERE 1=1";

$params = [];
$param_count = 1;

if ($search != "") {
    $query .= " AND CAST(c.c_id AS TEXT) ILIKE $" . $param_count;
    $params[] = "%" . $search . "%";
    $param_count++;
}

if ($status != "") {
    $query .= " AND c.status = $" . $param_count;
    $params[] = $status;
    $param_count++;
}

$query .= " ORDER BY c.c_id DESC";

if (!empty($params)) {
    $complaints_result = pg_query_params($conn, $query, $params);
} else {
    $complaints_result = pg_query($conn, $query);
}

if (!$complaints_result) {
    die("Query failed: " . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Complaints | Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, sans-serif;
}

html, body {
    margin: 0;
    padding: 0;
    min-height: 100%;
}

body{
    font-family: Arial;
    background: linear-gradient(rgba(11,60,93,0.85), rgba(11,60,93,0.85)),
                url("cyber3.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 100vh;
}

header{
    background: linear-gradient(90deg, #0b3c5d, #124e78);
    color:white;
    padding:14px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.2);
}

.logo-container{
    display:flex;
    align-items:center;
}

.logo{
    width:50px;
    height:50px;
    margin-right:10px;
}

.header-btn{
    background:white;
    color:#0b3c5d;
    border:none;
    padding:8px 14px;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    font-size:13px;
}

.header-btn:hover{
    background:#e3f2fd;
}

.page-title{
    text-align:center;
    margin:30px 0 20px;
    color:white;
    font-size:28px;
    font-weight:bold;
}

.container{
    width:90%;
    max-width:1250px;
    margin:0 auto 40px;
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 8px 24px rgba(0,0,0,0.08);
}

.msg{
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:14px;
    font-weight:600;
}

.success{
    background:#d4edda;
    color:#155724;
}

.error{
    background:#f8d7da;
    color:#721c24;
}

.search-box{
    display:flex;
    gap:10px;
    margin-bottom:20px;
    flex-wrap:wrap;
}

.search-box input,
.search-box select{
    padding:11px 14px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:14px;
}

.search-box input{
    flex:1;
    min-width:250px;
}

.search-box select{
    min-width:180px;
    background:white;
}

.search-box button{
    padding:11px 18px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
}

.search-btn{
    background:#0b3c5d;
    color:white;
}

.reset-btn{
    background:#6c757d;
    color:white;
}

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0b3c5d;
    color:white;
    padding:14px 10px;
    font-size:14px;
    text-align:center;
}

td{
    padding:14px 10px;
    border-bottom:1px solid #eee;
    text-align:center;
    font-size:14px;
    vertical-align:middle;
}

tr:nth-child(even){
    background:#f8fbff;
}

.status-badge{
    display:inline-block;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.status-pending{
    background:#fff3cd;
    color:#856404;
}

.status-assigned{
    background:#d1ecf1;
    color:#0c5460;
}

.status-review{
    background:#cce5ff;
    color:#004085;
}

.status-resolved{
    background:#d4edda;
    color:#155724;
}

.assign-select{
    padding:7px 10px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:13px;
    min-width:150px;
}

.assign-btn{
    background:#28a745;
    color:white;
    border:none;
    padding:7px 12px;
    border-radius:6px;
    cursor:pointer;
    font-size:13px;
    font-weight:600;
    margin-top:6px;
}

.detail-btn{
    background:#17a2b8;
    color:white;
    border:none;
    padding:7px 12px;
    border-radius:6px;
    cursor:pointer;
    font-size:13px;
    font-weight:600;
}

.detail-btn:hover{
    background:#138496;
}

.assigned-box{
    display:inline-block;
    background:#eef6ff;
    color:#0b3c5d;
    padding:8px 12px;
    border-radius:8px;
    font-size:13px;
    font-weight:600;
    line-height:1.5;
}

.detail-row{
    text-align:left;
    margin:4px 0;
}

.no-data{
    text-align:center;
    color:gray;
    padding:18px;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    z-index:999;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
}

.modal-content{
    background:white;
    width:90%;
    max-width:700px;
    margin:50px auto;
    padding:25px;
    border-radius:14px;
    position:relative;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

.close-btn{
    position:absolute;
    top:10px;
    right:18px;
    font-size:28px;
    font-weight:bold;
    color:#555;
    cursor:pointer;
}

.close-btn:hover{
    color:red;
}

.modal-title{
    text-align:center;
    color:#0b3c5d;
    margin-bottom:20px;
}

.modal-box{
    background:#f7f9fc;
    padding:12px 14px;
    border-radius:8px;
    margin-bottom:12px;
}

.modal-label{
    font-size:13px;
    color:#666;
    font-weight:bold;
    margin-bottom:4px;
}

.modal-value{
    font-size:15px;
    color:#222;
    word-break:break-word;
}
</style>
</head>
<body>

<header>
    <div class="logo-container">
        <img src="logoW.png.png" alt="Logo" class="logo">
        <h2>Admin Panel</h2>
    </div>
    <button class="header-btn" onclick="window.location.href='admin_dashboard.php'">Back</button>
</header>

<h2 class="page-title">View Complaints</h2>

<div class="container">

    <?php if ($message != "") { ?>
        <div class="msg success"><?php echo $message; ?></div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="msg error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search by Complaint ID" value="<?php echo htmlspecialchars($search); ?>">

        <select name="status">
            <option value="">All Status</option>
            <option value="Pending" <?php if ($status=="Pending") echo "selected"; ?>>Pending</option>
            <option value="Assigned" <?php if ($status=="Assigned") echo "selected"; ?>>Assigned</option>
            <option value="Under Review" <?php if ($status=="Under Review") echo "selected"; ?>>Under Review</option>
            <option value="Resolved" <?php if ($status=="Resolved") echo "selected"; ?>>Resolved</option>
        </select>

        <button type="submit" class="search-btn">Apply</button>
        <button type="button" class="reset-btn" onclick="window.location.href='view_complaints.php'">Reset</button>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Complaint ID</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Assign Officer</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($complaints_result && pg_num_rows($complaints_result) > 0) {
                    while ($row = pg_fetch_assoc($complaints_result)) {

                        $status_class = "";
                        if ($row['status'] == "Pending") $status_class = "status-pending";
                        elseif ($row['status'] == "Assigned") $status_class = "status-assigned";
                        elseif ($row['status'] == "Under Review") $status_class = "status-review";
                        elseif ($row['status'] == "Resolved") $status_class = "status-resolved";
                ?>
                <tr>
                    <td><?php echo $row['c_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                    <td>
                        <span class="status-badge <?php echo $status_class; ?>">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if (strtolower($row['status']) == "pending") { ?>
                            <form method="POST">
                                <input type="hidden" name="complaint_id" value="<?php echo $row['c_id']; ?>">
                                <select name="officer_id" class="assign-select" required>
                                    <option value="">Select Officer</option>
                                    <?php foreach ($officers as $officer) { ?>
                                        <option value="<?php echo $officer['o_id']; ?>">
                                            <?php echo htmlspecialchars($officer['name']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <br>
                                <button type="submit" name="assign_officer" class="assign-btn">Assign</button>
                            </form>
                        <?php } else { ?>
                            <div class="assigned-box">
                                <?php if ($row['officer_name'] != "") { ?>
                                    <div class="detail-row"><b>Name:</b> <?php echo htmlspecialchars($row['officer_name']); ?></div>
                                    <div class="detail-row"><b>Email:</b> <?php echo htmlspecialchars($row['officer_email']); ?></div>
                                <?php } else { ?>
                                    No officer assigned
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </td>
                    <td>
                        <button
                            type="button"
                            class="detail-btn"
                            onclick="showDetails(
                                '<?php echo htmlspecialchars($row['c_id'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['type'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['description'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['incident_date'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['status'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['evidence'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['officer_name'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['officer_email'], ENT_QUOTES); ?>'
                            )"
                        >
                            Details
                        </button>
                    </td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='no-data'>No complaints found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL -->
<div id="detailsModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2 class="modal-title">Complaint Details</h2>

        <div class="modal-box">
            <div class="modal-label">Complaint ID</div>
            <div class="modal-value" id="m_cid"></div>
        </div>

        <div class="modal-box">
            <div class="modal-label">Title</div>
            <div class="modal-value" id="m_title"></div>
        </div>

        <div class="modal-box">
            <div class="modal-label">Type</div>
            <div class="modal-value" id="m_type"></div>
        </div>

        <div class="modal-box">
            <div class="modal-label">Description</div>
            <div class="modal-value" id="m_description"></div>
        </div>

        <div class="modal-box">
            <div class="modal-label">Incident Date</div>
            <div class="modal-value" id="m_date"></div>
        </div>

        <div class="modal-box">
            <div class="modal-label">Status</div>
            <div class="modal-value" id="m_status"></div>
        </div>

        <div class="modal-box">
            <div class="modal-label">Evidence</div>
            <div class="modal-value" id="m_evidence"></div>
        </div>

        <div class="modal-box">
            <div class="modal-label">Assigned Officer</div>
            <div class="modal-value" id="m_officer"></div>
        </div>
    </div>
</div>

<script>
function showDetails(c_id, title, type, description, incident_date, status, evidence, officer_name, officer_email) {
    document.getElementById("m_cid").innerText = c_id;
    document.getElementById("m_title").innerText = title;
    document.getElementById("m_type").innerText = type;
    document.getElementById("m_description").innerText = description;
    document.getElementById("m_date").innerText = incident_date;
    document.getElementById("m_status").innerText = status;
    document.getElementById("m_evidence").innerText = evidence;

    if (officer_name !== "") {
        document.getElementById("m_officer").innerText = officer_name + " (" + officer_email + ")";
    } else {
        document.getElementById("m_officer").innerText = "Not Assigned";
    }

    document.getElementById("detailsModal").style.display = "block";
}

function closeModal() {
    document.getElementById("detailsModal").style.display = "none";
}

window.onclick = function(event) {
    let modal = document.getElementById("detailsModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

</body>
</html>
