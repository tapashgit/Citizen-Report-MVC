<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: issues.php");
    exit();
}

$issue_id = (int) $_GET['id'];
$uid = $_SESSION['user_id'];
$uid_str = (string) $uid;
$uname = $_SESSION['username'];
$msg = "";

// Fetch issue
$issue_res = mysqli_query($conn, "SELECT * FROM report_issues WHERE id = $issue_id");
if (!$issue_res || mysqli_num_rows($issue_res) == 0) {
    echo "Issue not found.";
    exit();
}
$issue = mysqli_fetch_assoc($issue_res);

// Radio React update (same reacted_users column logic as issues.php)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['react_val'])) {
    $val = $_POST['react_val'];
    $list = [];
    if (!empty($issue['reacted_users'])) {
        $list = array_filter(array_map('trim', explode(',', $issue['reacted_users'])));
    }

    if ($val === '1' && !in_array($uid_str, $list, true)) {
        $list[] = $uid_str;
    } elseif ($val === '0') {
        $list = array_values(array_diff($list, [$uid_str]));
    }

    $new_list = implode(',', $list);
    $new_count = count($list);
    $safe_list = mysqli_real_escape_string($conn, $new_list);

    mysqli_query(
        $conn,
        "UPDATE report_issues SET reacted_users = '$safe_list', upvotes = $new_count WHERE id = $issue_id"
    );

    header("Location: issue_detail.php?id=$issue_id");
    exit();
}

// Owner photo upload / replace
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_photo_btn'])) {
    if ($issue['user_id'] == $uid && !empty($_FILES['new_photo']['name'])) {
        if (!is_dir("uploads")) {
            mkdir("uploads");
        }
        $safe_name = time() . "_" . basename($_FILES['new_photo']['name']);
        if (move_uploaded_file($_FILES['new_photo']['tmp_name'], "uploads/" . $safe_name)) {
            $safe_sql = mysqli_real_escape_string($conn, $safe_name);
            mysqli_query($conn, "UPDATE report_issues SET photo = '$safe_sql' WHERE id = $issue_id AND user_id = '$uid'");
            $msg = "Photo updated.";
            $issue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM report_issues WHERE id = $issue_id"));
        }
    } else {
        $msg = "Only the owner can update the photo.";
    }
}

// Add comment (saves to issue_comments table)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_comment'])) {
    $comment = trim($_POST['comment_text']);
    if ($comment != "") {
        $c_uid = mysqli_real_escape_string($conn, $uid);
        $c_uname = mysqli_real_escape_string($conn, $uname);
        $c_text = mysqli_real_escape_string($conn, $comment);
        mysqli_query(
            $conn,
            "INSERT INTO issue_comments (issue_id, user_id, username, comment_text)
             VALUES ($issue_id, '$c_uid', '$c_uname', '$c_text')"
        );
        header("Location: issue_detail.php?id=$issue_id");
        exit();
    }
}

// Prepare react info
$react_list = [];
if (!empty($issue['reacted_users'])) {
    $react_list = array_filter(array_map('trim', explode(',', $issue['reacted_users'])));
}
$has_reacted = in_array($uid_str, $react_list, true);
$total_reacts = count($react_list);

$comments_res = mysqli_query($conn, "SELECT * FROM issue_comments WHERE issue_id = $issue_id ORDER BY id DESC");
$map_url = "https://www.google.com/maps/search/?api=1&query=" . urlencode($issue['location']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Issue Details</title>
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
        <a href="issues.php">← Back to Public Issues</a>
        <h2>Issue Details (#<?php echo $issue_id; ?>)</h2>

        <?php if ($msg != "") { ?>
            <p><b><?php echo htmlspecialchars($msg); ?></b></p>
        <?php } ?>

        <table>
            <tr>
                <th>Field</th>
                <th>Details</th>
            </tr>
            <tr>
                <td>Issue ID</td>
                <td><?php echo $issue_id; ?></td>
            </tr>
            <tr>
                <td>Issue Type</td>
                <td><?php echo htmlspecialchars($issue['issue_type']); ?></td>
            </tr>
            <tr>
                <td>Reported By</td>
                <td><?php echo htmlspecialchars($issue['fullname']); ?></td>
            </tr>
            <tr>
                <td>Location</td>
                <td>
                    <?php echo htmlspecialchars($issue['location']); ?>
                    | <a href="<?php echo $map_url; ?>" target="_blank">Open in Google Maps</a>
                </td>
            </tr>
            <tr>
                <td>Status</td>
                <td><?php echo htmlspecialchars($issue['status']); ?></td>
            </tr>
            <tr>
                <td>Description</td>
                <td><?php echo nl2br(htmlspecialchars($issue['description'])); ?></td>
            </tr>
            <tr>
                <td>React</td>
                <td>
                    <form method="post" style="display:inline;">
                        <label><input type="radio" name="react_val" value="1" <?php echo $has_reacted ? 'checked' : ''; ?> onchange="this.form.submit();"> React</label>
                        <label><input type="radio" name="react_val" value="0" <?php echo !$has_reacted ? 'checked' : ''; ?> onchange="this.form.submit();"> None</label>
                        <span>(<?php echo $total_reacts; ?>)</span>
                    </form>
                </td>
            </tr>
            <tr>
                <td>Photo</td>
                <td>
                    <?php if (!empty($issue['photo']) && file_exists("uploads/" . $issue['photo'])) { ?>
                        <a href="uploads/<?php echo htmlspecialchars($issue['photo']); ?>" target="_blank">
                            <img src="uploads/<?php echo htmlspecialchars($issue['photo']); ?>" alt="Issue Photo" style="width: 320px; max-width: 100%; height: auto;">
                        </a>
                    <?php } else { ?>
                        No Photo
                    <?php } ?>

                    <?php if ($issue['user_id'] == $uid) { ?>
                        <form method="post" enctype="multipart/form-data" style="margin-top: 10px;">
                            <input type="file" name="new_photo" accept="image/*" required>
                            <input type="submit" name="upload_photo_btn" value="Upload / Replace">
                        </form>
                    <?php } ?>
                </td>
            </tr>
        </table>

        <h3 style="margin-top: 25px;">Comments</h3>
        <form method="post" style="margin-bottom: 15px;">
            <textarea name="comment_text" rows="3" placeholder="Write a comment about this issue..." required></textarea>
            <br><br>
            <input type="submit" name="add_comment" value="Post Comment">
        </form>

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
