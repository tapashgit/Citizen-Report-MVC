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
$username = $_SESSION['username'] ?? '';
$msg = "";
$updated_profile = null;

$has_password_col = false;
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'password'");
if ($col_check && mysqli_num_rows($col_check) > 0) {
    $has_password_col = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $new_username = trim($_POST['username'] ?? '');
    $new_password = $_POST['password'] ?? '';
    $password_changed = false;

    if ($new_username !== '') {
        $u_safe = mysqli_real_escape_string($conn, $new_username);

        if ($new_password !== '') {
            if ($has_password_col) {
                $p_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $p_safe = mysqli_real_escape_string($conn, $p_hash);
                mysqli_query($conn, "UPDATE users SET username = '$u_safe', password = '$p_safe' WHERE id = $user_id");
                $password_changed = true;
                $msg = "Profile and password updated.";
            } else {
                mysqli_query($conn, "UPDATE users SET username = '$u_safe' WHERE id = $user_id");
                $msg = "Username updated. (No 'password' column in users table to save password.)";
            }
        } else {
            mysqli_query($conn, "UPDATE users SET username = '$u_safe' WHERE id = $user_id");
            $msg = "Profile updated.";
        }

        $_SESSION['username'] = $new_username;
        $username = $new_username;
        $updated_profile = [
            "id" => $user_id,
            "username" => $username,
            "password_status" => $password_changed ? "Changed" : "Unchanged"
        ];
    }
}

if (isset($_GET['delete_account']) && $_GET['delete_account'] == '1') {
    mysqli_query($conn, "DELETE FROM community_comments WHERE user_id = $user_id");
    mysqli_query($conn, "DELETE FROM community_posts WHERE user_id = $user_id");
    mysqli_query($conn, "DELETE FROM report_issues WHERE user_id = $user_id");
    mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete_issue']) && is_numeric($_GET['delete_issue'])) {
    $del_issue_id = (int)$_GET['delete_issue'];
    mysqli_query($conn, "DELETE FROM report_issues WHERE id = $del_issue_id AND user_id = $user_id");
    header("Location: profile.php");
    exit();
}

if (isset($_GET['delete_community']) && is_numeric($_GET['delete_community'])) {
    $del_id = (int)$_GET['delete_community'];
    mysqli_query($conn, "DELETE FROM community_comments WHERE post_id = $del_id");
    mysqli_query($conn, "DELETE FROM community_posts WHERE id = $del_id AND user_id = $user_id");
    header("Location: profile.php");
    exit();
}

$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id LIMIT 1");
$user = ($user_res && mysqli_num_rows($user_res) > 0) ? mysqli_fetch_assoc($user_res) : null;
if ($user && !empty($user['username'])) {
    $username = $user['username'];
}

$issues_res = mysqli_query($conn, "SELECT * FROM report_issues WHERE user_id = $user_id ORDER BY id DESC");
$my_community_res = mysqli_query($conn, "SELECT * FROM community_posts WHERE user_id = $user_id ORDER BY id DESC");
$show_edit_profile = isset($_GET['edit_profile']) && $_GET['edit_profile'] == '1';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - My Profile</title>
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
        <h2>My Profile</h2>
        <p>Name: <?php echo htmlspecialchars($username); ?> | ID: <?php echo $user_id; ?></p>

        <?php if ($msg !== '') { ?>
            <p><strong><?php echo htmlspecialchars($msg); ?></strong></p>
        <?php } ?>

        <div id="profileUpdateBox" style="display:none; margin:15px 0; padding:12px 15px; border:1px solid #0b5e2e; background:#f4f9f6;"></div>

        <a href="profile.php?edit_profile=1">Update Profile</a> |
        <a href="profile.php?delete_account=1" onclick="return confirm('Delete your account and all your data?');">Delete Account</a>
        <br><br>

        <?php if ($show_edit_profile) { ?>
            <form method="post" style="margin-bottom: 20px;">
                <label>Username:</label><br>
                <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                <br><br>
                <label>New Password (leave blank to keep current):</label><br>
                <input type="password" name="password">
                <br><br>
                <input type="submit" name="update_profile" value="Save Profile">
                <a href="profile.php">Cancel</a>
            </form>
        <?php } ?>

        <h3>My Issues</h3>
        <table>
            <tr>
                <th>Issue ID</th>
                <th>Issue Type</th>
                <th>Location</th>
                <th>Description</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if ($issues_res && mysqli_num_rows($issues_res) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($issues_res)) { ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['issue_type'] ?? $row['category'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['location'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?></td>
                        <td>
                            <a href="edit_issue.php?id=<?php echo (int)$row['id']; ?>">Update</a> |
                            <a href="profile.php?delete_issue=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this issue?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="6">No issues found.</td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <h3>My Community Help Posts</h3>
        <table>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Location</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
            <?php if ($my_community_res && mysqli_num_rows($my_community_res) > 0) { ?>
                <?php while ($cp = mysqli_fetch_assoc($my_community_res)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cp['title']); ?></td>
                        <td><?php echo htmlspecialchars($cp['category']); ?></td>
                        <td><?php echo htmlspecialchars($cp['location']); ?></td>
                        <td><?php echo htmlspecialchars($cp['contact']); ?></td>
                        <td>
                            <a href="edit_community.php?id=<?php echo (int)$cp['id']; ?>">Update</a> |
                            <a href="profile.php?delete_community=<?php echo (int)$cp['id']; ?>" onclick="return confirm('Delete this post?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5">No community posts yet.</td>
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

    <script>
        function showUpdatedProfile(id, username, passStatus) {
            var box = document.getElementById("profileUpdateBox");
            box.style.display = "block";
            box.innerHTML =
                "<h4>Updated Profile Details</h4>" +
                "<p><b>ID:</b> " + id + "</p>" +
                "<p><b>Username:</b> " + username + "</p>" +
                "<p><b>Password:</b> " + passStatus + "</p>";
        }

        <?php if ($updated_profile !== null) { ?>
        showUpdatedProfile(
            "<?php echo addslashes((string)$updated_profile['id']); ?>",
            "<?php echo addslashes($updated_profile['username']); ?>",
            "<?php echo addslashes($updated_profile['password_status']); ?>"
        );
        <?php } ?>
    </script>
</body>
</html>
