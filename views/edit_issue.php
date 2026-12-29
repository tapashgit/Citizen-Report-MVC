<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($conn)) {
    include(__DIR__ . "/../models/db.php");
}

$user_id = (int)$_SESSION['user_id'];
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: profile.php");
    exit();
}

$issue_id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM report_issues WHERE id = $issue_id AND user_id = $user_id LIMIT 1");
if (!$res || mysqli_num_rows($res) == 0) {
    echo "Issue not found.";
    exit();
}
$issue = mysqli_fetch_assoc($res);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_issue'])) {
    $issue_type = trim($_POST['issue_type'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = trim($_POST['status'] ?? 'Pending');

    if ($location !== '' && $description !== '') {
        $t_safe = mysqli_real_escape_string($conn, $issue_type);
        $l_safe = mysqli_real_escape_string($conn, $location);
        $d_safe = mysqli_real_escape_string($conn, $description);
        $s_safe = mysqli_real_escape_string($conn, $status);

        $has_issue_type = array_key_exists('issue_type', $issue);
        if ($has_issue_type) {
            mysqli_query(
                $conn,
                "UPDATE report_issues SET issue_type = '$t_safe', location = '$l_safe', description = '$d_safe', status = '$s_safe' WHERE id = $issue_id AND user_id = $user_id"
            );
        } else {
            mysqli_query(
                $conn,
                "UPDATE report_issues SET category = '$t_safe', location = '$l_safe', description = '$d_safe', status = '$s_safe' WHERE id = $issue_id AND user_id = $user_id"
            );
        }
        header("Location: profile.php");
        exit();
    }
}

$current_type = $issue['issue_type'] ?? $issue['category'] ?? '';
$current_status = $issue['status'] ?? 'Pending';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Edit Issue</title>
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
        <a href="view_posts.php">View Posts</a>
        <a href="about.php">About</a>
        <a href="profile.php">My Profile</a>
        <a href="login.php?logout=1">Logout</a>
    </div>

    <div class="section">
        <a href="profile.php">Back to Profile</a>
        <h2>Edit Issue #<?php echo $issue_id; ?></h2>

        <form method="post">
            <label>Issue Type:</label><br>
            <input type="text" name="issue_type" value="<?php echo htmlspecialchars($current_type); ?>" required>
            <br><br>

            <label>Location:</label><br>
            <input type="text" name="location" value="<?php echo htmlspecialchars($issue['location'] ?? ''); ?>" required>
            <br><br>

            <label>Description:</label><br>
            <textarea name="description" rows="4" required><?php echo htmlspecialchars($issue['description'] ?? ''); ?></textarea>
            <br><br>

            <label>Status:</label><br>
            <select name="status" required>
                <option value="Pending" <?php if ($current_status === 'Pending') echo 'selected'; ?>>Pending</option>
                <option value="In Progress" <?php if ($current_status === 'In Progress') echo 'selected'; ?>>In Progress</option>
                <option value="Resolved" <?php if ($current_status === 'Resolved') echo 'selected'; ?>>Resolved</option>
            </select>
            <br><br>

            <input type="submit" name="update_issue" value="Update Issue">
        </form>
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
