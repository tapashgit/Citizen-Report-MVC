<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_posts.php");
    exit();
}

$post_id = (int)$_GET['id'];
$uid = $_SESSION['user_id'];
$uname = $_SESSION['username'];
$js_msg = "";

$post_res = mysqli_query($conn, "SELECT * FROM community_posts WHERE id = $post_id LIMIT 1");
if (!$post_res || mysqli_num_rows($post_res) == 0) {
    echo "Post not found.";
    exit();
}
$post = mysqli_fetch_assoc($post_res);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_comment'])) {
    $comment = trim($_POST['comment_text']);
    if ($comment != "") {
        $c_uid = mysqli_real_escape_string($conn, (string)$uid);
        $c_uname = mysqli_real_escape_string($conn, $uname);
        $c_text = mysqli_real_escape_string($conn, $comment);

        mysqli_query(
            $conn,
            "INSERT INTO community_comments (post_id, user_id, username, comment_text)
             VALUES ($post_id, '$c_uid', '$c_uname', '$c_text')"
        );
        $js_msg = "Comment added!";
    }
}

$com_res = mysqli_query($conn, "SELECT * FROM community_comments WHERE post_id = $post_id ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Post Details</title>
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
        <a href="view_posts.php">View Posts</a>
        <a href="about.php">About</a>
        <a href="profile.php">My Profile</a>
        <a href="login.php?logout=1">Logout</a>
    </div>

    <div class="section">
        <a href="view_posts.php">Back to Posts</a>
        <h2><?php echo htmlspecialchars($post['title']); ?></h2>

        <table>
            <tr>
                <th>Field</th>
                <th>Details</th>
            </tr>
            <tr>
                <td>Category</td>
                <td><?php echo htmlspecialchars($post['category']); ?></td>
            </tr>
            <tr>
                <td>Posted By</td>
                <td><?php echo htmlspecialchars($post['username']); ?></td>
            </tr>
            <tr>
                <td>Location</td>
                <td><?php echo htmlspecialchars($post['location']); ?></td>
            </tr>
            <tr>
                <td>Contact</td>
                <td><?php echo htmlspecialchars($post['contact']); ?></td>
            </tr>
            <tr>
                <td>Description</td>
                <td><?php echo nl2br(htmlspecialchars($post['description'])); ?></td>
            </tr>
            <?php if (!empty($post['image'])) { ?>
            <tr>
                <td>Photo</td>
                <td><img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image" style="max-width: 350px; height: auto;"></td>
            </tr>
            <?php } ?>
        </table>

        <h3>Comments</h3>
        <form method="post">
            <textarea name="comment_text" rows="3" placeholder="Write a comment..." required></textarea>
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
            <?php if ($com_res && mysqli_num_rows($com_res) > 0) { ?>
                <?php while ($c = mysqli_fetch_assoc($com_res)) { ?>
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

    <?php if ($js_msg != "") { ?>
    <script>
        alert("<?php echo addslashes($js_msg); ?>");
    </script>
    <?php } ?>
</body>
</html>
