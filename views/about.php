<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - About</title>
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




    <div class="section">
        <h2>About Citizen Report</h2>
        <p>Citizen Report is a platform designed to connect citizens with local authorities to report and resolve public issues quickly and transparently.</p>

        <h3>Common Issues We Cover</h3>
        <ul>
            <li>Road Damage and Potholes</li>
            <li>Garbage Collection and Waste Management</li>
            <li>Water Supply Disruptions</li>
            <li>Electricity and Streetlight Issues</li>
            <li>Drainage and Waterlogging Problems</li>
        </ul>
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
