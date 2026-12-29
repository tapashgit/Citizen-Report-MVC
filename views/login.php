<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($conn)) {
    include(__DIR__ . "/../models/db.php");
}

if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? $_POST['name'] ?? '');
    $user_id_input = trim($_POST['user_id'] ?? $_POST['id'] ?? '');

    if ($username === '' || $user_id_input === '') {
        $error = "Please enter both Name and ID.";
    } else {
        $u_safe = mysqli_real_escape_string($conn, $username);
        $uid_safe = mysqli_real_escape_string($conn, $user_id_input);

        $res = mysqli_query(
            $conn,
            "SELECT * FROM users WHERE TRIM(username) = '$u_safe' AND (TRIM(user_id) = '$uid_safe' OR id = '$uid_safe') LIMIT 1"
        );

        if ($res && mysqli_num_rows($res) >= 1) {
            $user = mysqli_fetch_assoc($res);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid Name or ID.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Login</title>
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
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
        <a href="about.php">About</a>
    </div>

    <div class="section">
        <h2>Login</h2>
        <?php if ($error !== '') { ?>
            <p style="color: #c0392b; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <form method="post">
            <label>Name:</label><br>
            <input type="text" name="username" required>
            <br><br>

            <label>ID:</label><br>
            <input type="text" name="user_id" required>
            <br><br>

            <input type="submit" value="Login">
        </form>
        <br>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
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
