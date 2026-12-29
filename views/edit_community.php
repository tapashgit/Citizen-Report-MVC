<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$user_id = (int)$_SESSION['user_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: profile.php");
    exit();
}

$post_id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM community_posts WHERE id = $post_id AND user_id = $user_id LIMIT 1");
if (!$res || mysqli_num_rows($res) == 0) {
    echo "Post not found.";
    exit();
}
$post = mysqli_fetch_assoc($res);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_post'])) {
    $category = trim($_POST['category']);
    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    $contact = trim($_POST['contact']);
    $image_name = $post['image'];

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image_name);
    }

    if ($title != "" && $location != "" && $description != "" && $contact != "") {
        $c_cat = mysqli_real_escape_string($conn, $category);
        $c_title = mysqli_real_escape_string($conn, $title);
        $c_loc = mysqli_real_escape_string($conn, $location);
        $c_desc = mysqli_real_escape_string($conn, $description);
        $c_con = mysqli_real_escape_string($conn, $contact);
        $c_img = mysqli_real_escape_string($conn, $image_name);

        mysqli_query(
            $conn,
            "UPDATE community_posts
             SET category='$c_cat', title='$c_title', location='$c_loc', description='$c_desc', contact='$c_con', image='$c_img'
             WHERE id=$post_id AND user_id=$user_id"
        );
        header("Location: profile.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Edit Community Post</title>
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
        <a href="profile.php">Back to Profile</a>
        <h2>Edit Community Post</h2>

        <form method="post" enctype="multipart/form-data">
            <label>Category:</label><br>
            <select name="category" required>
                <option value="Help Needed" <?php if ($post['category'] == 'Help Needed') echo 'selected'; ?>>Help Needed</option>
                <option value="Lost & Found" <?php if ($post['category'] == 'Lost & Found') echo 'selected'; ?>>Lost & Found</option>
                <option value="Free Donation" <?php if ($post['category'] == 'Free Donation') echo 'selected'; ?>>Free Donation</option>
            </select>
            <br><br>

            <label>Title:</label><br>
            <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
            <br><br>

            <label>Location:</label><br>
            <input type="text" name="location" value="<?php echo htmlspecialchars($post['location']); ?>" required>
            <br><br>

            <label>Description:</label><br>
            <textarea name="description" rows="4" required><?php echo htmlspecialchars($post['description']); ?></textarea>
            <br><br>

            <label>Contact Info:</label><br>
            <input type="text" name="contact" value="<?php echo htmlspecialchars($post['contact']); ?>" required>
            <br><br>

            <label>Change Photo (Optional):</label><br>
            <input type="file" name="image" accept="image/*">
            <br><br>

            <input type="submit" name="update_post" value="Update Post">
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
