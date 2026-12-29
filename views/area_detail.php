<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: areas.php");
    exit();
}

$area_id = (int) $_GET['id'];
$uid = $_SESSION['user_id'];
$uname = $_SESSION['username'];

$area_res = mysqli_query($conn, "SELECT * FROM areas WHERE id = $area_id");
if (!$area_res || mysqli_num_rows($area_res) == 0) {
    echo "Area not found.";
    exit();
}
$area = mysqli_fetch_assoc($area_res);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_comment'])) {
    $comment = trim($_POST['comment_text']);
    if ($comment != "") {
        $c_uid = mysqli_real_escape_string($conn, (string) $uid);
        $c_uname = mysqli_real_escape_string($conn, $uname);
        $c_text = mysqli_real_escape_string($conn, $comment);

        mysqli_query(
            $conn,
            "INSERT INTO area_comments (area_id, user_id, username, comment_text)
             VALUES ($area_id, '$c_uid', '$c_uname', '$c_text')"
        );
        header("Location: area_detail.php?id=$area_id");
        exit();
    }
}

$comments_res = mysqli_query($conn, "SELECT * FROM area_comments WHERE area_id = $area_id ORDER BY id DESC");
$map_url = "https://www.google.com/maps/search/?api=1&query=" . urlencode($area['area_name'] . ", Dhaka");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Area Details</title>
    <link rel="stylesheet" href="../views/style.css">
</head>
<body>
    <div class="header">
        <div>
            <h1><span class="all">C</span>itizen Report</h1>
            <p>A Citizen-Powered Public Issue Reporting Platform</p>
        </div>
        <div>
            <img src="./last.jpg" alt="Name">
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
        <a href="areas.php">Back to Areas</a>
        <h2>Area Details: <?php echo htmlspecialchars($area['area_name']); ?></h2>

        <table>
            <tr>
                <th>Field</th>
                <th>Details</th>
            </tr>
            <tr>
                <td>Area Name</td>
                <td><?php echo htmlspecialchars($area['area_name']); ?></td>
            </tr>
            <tr>
                <td>Safety Level</td>
                <td><?php echo htmlspecialchars($area['safety_level']); ?></td>
            </tr>
            <tr>
                <td>Location</td>
                <td>
                    <?php echo htmlspecialchars($area['area_name'] . ", Dhaka"); ?>
                    | <a href="<?php echo $map_url; ?>" target="_blank">Open in Google Maps</a>
                </td>
            </tr>
            <tr>
                <td>Description</td>
                <td><?php echo nl2br(htmlspecialchars($area['description'])); ?></td>
            </tr>
            <tr>
                <td>Police Station</td>
                <td><?php echo htmlspecialchars($area['police_station']); ?></td>
            </tr>
            <tr>
                <td>Nearby Hospital</td>
                <td><?php echo htmlspecialchars($area['hospital']); ?></td>
            </tr>
            <tr>
                <td>Emergency Numbers</td>
                <td><?php echo htmlspecialchars($area['emergency_num']); ?></td>
            </tr>
        </table>

        <h3>Visitor Comments</h3>
        <form method="post">
            <textarea name="comment_text" rows="3" placeholder="Share your visiting experience or safety note..." required></textarea>
            <br><br>
            <input type="submit" name="add_comment" value="Post Comment">
        </form>
        <br>

        <table>
            <tr>
                <th>User</th>
                <th>Comment</th>
                <th>Time</th>
            </tr>
            <?php if ($comments_res && mysqli_num_rows($comments_res) > 0) { ?>
                <?php while ($c = mysqli_fetch_assoc($comments_res)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['username']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($c['comment_text'])); ?></td>
                        <td><?php echo htmlspecialchars($c['created_at']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="3">No comments yet.</td>
                </tr>
            <?php } ?>
        </table>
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
