<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$total_res = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM report_issues");
$total_reports = mysqli_fetch_assoc($total_res)["cnt"];

$resolved_res = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM report_issues WHERE status = 'Resolved'");
$resolved_issues = mysqli_fetch_assoc($resolved_res)["cnt"];

$pending_issues = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM report_issues WHERE status = 'Pending'"))["cnt"];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Home</title>
    <link rel="stylesheet" href="../views/style.css">
</head>
<body>
    <div class="header">
        <div>
            <h1><span class="all">C</span>itizen Report</h1>
            <p>A Citizen-Powered Public Issue Reporting Platform</p>
        </div>
        <div>
            <img src="../views/last.jpg" alt="Name">
        </div>
    </div>

<div class="navigation">
    <a href="index.php">Home</a>
    <a href="report.php">Report Issue</a>
    <a href="issues.php">Public Issues</a>
    <a href="areas.php">Area Safety & Visiting</a>
    <a href="community.php">Community Help</a>
    <a href="about.php">About</a>
    <a href="profile.php">My Profile</a>
    <a href="login.php?logout=1">Logout</a>
</div>




    <div class="welcome">
        <h2>Make Your Community Better</h2>
        <p>Report public problems in your area and help make your community safer, cleaner and better.</p>
        <a href="report.php" class="button">Report an Issue</a>
    </div>

    <div class="statistics">
        <div class="stat-box">
            <h2><?php echo $total_reports; ?></h2>
            <p>Total Reports</p>
        </div>
        <div class="stat-box">
            <h2><?php echo $resolved_issues; ?></h2>
            <p>Resolved Issues</p>
        </div>
        <div class="stat-box">
            <h2><?php echo $pending_issues; ?></h2>
            <p>Pending Issues</p>
        </div>
    </div>

    <div class="footer">
        <div>
            <p>Citizen Report | A Citizen-Powered Public Issue Reporting Platform</p>
        </div>
        <div>
            <p>© 2026 Citizen Report</p>
        </div>
    </div>
</body>
</html>
