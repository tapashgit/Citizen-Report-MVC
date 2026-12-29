<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$msg = "";
$error = "";
$submitted_report = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_SESSION['user_id'];
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $issue_type = trim($_POST['issue'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $photo = "";

    if ($fullname === "" || $location === "") {
        $error = "Full Name and Issue Location are required.";
    } else {
        if (!empty($_FILES['photo']['name'])) {
            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed, true)) {
                $photo = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
                if (!move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo)) {
                    $photo = "";
                    $error = "Photo upload failed. Report saved without photo.";
                }
            } else {
                $photo = "";
                $error = "Only JPG, JPEG, PNG, GIF, WEBP images are allowed.";
            }
        }

        $s_uid = mysqli_real_escape_string($conn, (string)$uid);
        $s_fullname = mysqli_real_escape_string($conn, $fullname);
        $s_email = mysqli_real_escape_string($conn, $email);
        $s_type = mysqli_real_escape_string($conn, $issue_type);
        $s_loc = mysqli_real_escape_string($conn, $location);
        $s_desc = mysqli_real_escape_string($conn, $description);
        $s_photo = mysqli_real_escape_string($conn, $photo);

        $sql = "INSERT INTO report_issues (user_id, fullname, email, issue_type, location, description, photo)
                VALUES ('$s_uid', '$s_fullname', '$s_email', '$s_type', '$s_loc', '$s_desc', '$s_photo')";

        if (mysqli_query($conn, $sql)) {
            $new_id = mysqli_insert_id($conn);
            $msg = "Report submitted successfully.";
            $submitted_report = [
                'id' => $new_id,
                'fullname' => $fullname,
                'email' => $email,
                'issue_type' => $issue_type,
                'location' => $location,
                'description' => $description,
                'photo' => $photo
            ];
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Report Issue</title>
    <link rel="stylesheet" href="../views/style.css">
    <style>
        #jsReportView {
            display: none;
            border: 1px solid #0b5d3b;
            background: #f4fbf7;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        #jsReportView table {
            margin-top: 12px;
        }
        .err-box {
            color: #b00020;
            background: #fdecea;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 14px;
        }
    </style>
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
        <h2>Report a Public Issue</h2>

        <?php if ($error !== "") { ?>
            <div class="err-box"><b><?php echo htmlspecialchars($error); ?></b></div>
        <?php } ?>

        <!-- JS Submitted View -->
        <div id="jsReportView">
            <h3 style="margin-top:0; color:#0b5d3b;">Report Submitted (ID #<span id="rv_id"></span>)</h3>
            <p id="rv_msg"></p>
            <table>
                <tr><th>Full Name</th><td id="rv_fullname"></td></tr>
                <tr><th>Email</th><td id="rv_email"></td></tr>
                <tr><th>Issue Type</th><td id="rv_type"></td></tr>
                <tr><th>Location</th><td id="rv_location"></td></tr>
                <tr><th>Description</th><td id="rv_description"></td></tr>
                <tr><th>Photo</th><td id="rv_photo"></td></tr>
            </table>
            <br>
            <a href="issues.php" class="button">View Public Issues</a>
            <button type="button" id="reportAnotherBtn" class="button" style="border:none; cursor:pointer;">Report Another Issue</button>
        </div>

        <form method="post" enctype="multipart/form-data" id="reportForm">
            <div>
                <label for="fullname">Full Name:</label>
                <input type="text" name="fullname" id="fullname" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required>
            </div>
            <br>

            <div>
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" placeholder="Enter your email">
            </div>
            <br>

            <div>
                <label for="issue">Issue Type:</label>
                <select name="issue" id="issue">
                    <option value="Road Damage">Road Damage</option>
                    <option value="Garbage Problem">Garbage Problem</option>
                    <option value="Water Supply">Water Supply</option>
                    <option value="Electricity Problem">Electricity Problem</option>
                    <option value="Drainage Problem">Drainage Problem</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <br>

            <div>
                <label for="location">Issue Location:</label>
                <input type="text" name="location" id="location" placeholder="Enter location" required>
            </div>
            <br>

            <div>
                <label for="description">Issue Description:</label>
                <textarea name="description" id="description" rows="5" placeholder="Describe the problem"></textarea>
            </div>
            <br>

            <div>
                <label for="photo">Upload Photo:</label>
                <input type="file" name="photo" id="photo" accept="image/*">
            </div>
            <br>

            <input type="submit" value="Submit Report">
            <input type="reset" value="Clear">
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

    <script>
    (function () {
        const submittedData = <?php echo $submitted_report ? json_encode($submitted_report, JSON_UNESCAPED_UNICODE) : 'null'; ?>;
        const submitMsg = <?php echo json_encode($msg, JSON_UNESCAPED_UNICODE); ?>;
        const viewBox = document.getElementById("jsReportView");
        const form = document.getElementById("reportForm");
        const anotherBtn = document.getElementById("reportAnotherBtn");

        if (submittedData) {
            document.getElementById("rv_id").textContent = submittedData.id;
            document.getElementById("rv_msg").textContent = submitMsg;
            document.getElementById("rv_fullname").textContent = submittedData.fullname;
            document.getElementById("rv_email").textContent = submittedData.email || "-";
            document.getElementById("rv_type").textContent = submittedData.issue_type;
            document.getElementById("rv_location").textContent = submittedData.location;
            document.getElementById("rv_description").textContent = submittedData.description || "-";

            const photoCell = document.getElementById("rv_photo");
            if (submittedData.photo) {
                const img = document.createElement("img");
                img.src = "uploads/" + submittedData.photo;
                img.alt = "Uploaded Photo";
                img.style.maxWidth = "260px";
                img.style.height = "auto";
                photoCell.appendChild(img);
            } else {
                photoCell.textContent = "No photo uploaded";
            }

            viewBox.style.display = "block";
            form.style.display = "none";
        }

        if (anotherBtn) {
            anotherBtn.addEventListener("click", function () {
                viewBox.style.display = "none";
                form.style.display = "block";
                form.reset();
            });
        }
    })();
    </script>
</body>
</html>
