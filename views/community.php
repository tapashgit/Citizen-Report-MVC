<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$uid = (int)$_SESSION['user_id'];
$uname = $_SESSION['username'] ?? 'User';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_add_post'])) {
    header('Content-Type: application/json');

    $category = trim($_POST['category'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $image_name = "";

    if ($title === '' || $location === '' || $description === '' || $contact === '') {
        echo json_encode(["ok" => false, "error" => "Please fill in all required fields."]);
        exit();
    }

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . "_" . preg_replace("/[^A-Za-z0-9._-]/", "_", basename($_FILES['image']['name']));
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image_name);
    }

    $c_uname = mysqli_real_escape_string($conn, $uname);
    $c_cat = mysqli_real_escape_string($conn, $category);
    $c_title = mysqli_real_escape_string($conn, $title);
    $c_loc = mysqli_real_escape_string($conn, $location);
    $c_desc = mysqli_real_escape_string($conn, $description);
    $c_img = mysqli_real_escape_string($conn, $image_name);
    $c_con = mysqli_real_escape_string($conn, $contact);

    $sql = "INSERT INTO community_posts (user_id, username, category, title, location, description, image, contact)
            VALUES ($uid, '$c_uname', '$c_cat', '$c_title', '$c_loc', '$c_desc', '$c_img', '$c_con')";

    if (mysqli_query($conn, $sql)) {
        $new_id = mysqli_insert_id($conn);
        echo json_encode([
            "ok" => true,
            "post" => [
                "id" => $new_id,
                "username" => $uname,
                "category" => $category,
                "title" => $title,
                "location" => $location,
                "description" => $description,
                "contact" => $contact,
                "image" => $image_name
            ]
        ]);
    } else {
        echo json_encode(["ok" => false, "error" => mysqli_error($conn)]);
    }
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Community Help</title>
    <link rel="stylesheet" href="../views/style.css">
    <style>
        .js-post-preview {
            display: none;
            margin-top: 25px;
            border: 1px solid #0b5e2e;
            border-radius: 6px;
            padding: 18px;
            background: #f7fbf8;
        }
        .js-post-preview img {
            max-width: 320px;
            height: auto;
            margin-top: 10px;
            border-radius: 4px;
        }
        .js-error-text {
            color: #c0392b;
            font-weight: bold;
            margin-top: 10px;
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
        <a href="view_posts.php">View Posts</a>
        <a href="about.php">About</a>
        <a href="profile.php">My Profile</a>
        <a href="login.php?logout=1">Logout</a>
    </div>

    <div class="section">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Community Help</h2>
            <a href="view_posts.php" style="background-color: #0b5e2e; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold;">View Posts</a>
        </div>
        <p>Post if you need help, lost or found something, or want to donate items for free.</p>

        <form id="communityForm" method="post" enctype="multipart/form-data">
            <label>Category:</label><br>
            <select name="category" id="category" required>
                <option value="Help Needed">Help Needed</option>
                <option value="Lost & Found">Lost & Found</option>
                <option value="Free Donation">Free Donation</option>
            </select>
            <br><br>

            <label>Title:</label><br>
            <input type="text" name="title" id="title" placeholder="Short title (e.g. Lost Wallet, Free Books)" required>
            <br><br>

            <label>Location:</label><br>
            <input type="text" name="location" id="location" placeholder="Area name (e.g. Kuril, Farmgate)" required>
            <br><br>

            <label>Description:</label><br>
            <textarea name="description" id="description" rows="3" placeholder="Write details..." required></textarea>
            <br><br>

            <label>Contact Info:</label><br>
            <input type="text" name="contact" id="contact" placeholder="Phone number or email" required>
            <br><br>

            <label>Photo (Optional):</label><br>
            <input type="file" name="image" id="image" accept="image/*">
            <br><br>

            <input type="submit" id="submitBtn" value="Post">
        </form>

        <div id="formError" class="js-error-text"></div>

        <div id="submittedPostDetails" class="js-post-preview">
            <h3 id="previewTitle"></h3>
            <p><strong>Category:</strong> <span id="previewCategory"></span></p>
            <p><strong>Posted By:</strong> <span id="previewUser"></span></p>
            <p><strong>Location:</strong> <span id="previewLocation"></span></p>
            <p><strong>Contact:</strong> <span id="previewContact"></span></p>
            <p><strong>Description:</strong></p>
            <p id="previewDescription"></p>
            <div id="previewImageWrap"></div>
            <br>
            <a id="previewDetailLink" href="#">Open Full Post & Comment</a>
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

    <script>
        document.getElementById("communityForm").addEventListener("submit", function (e) {
            e.preventDefault();

            var form = this;
            var btn = document.getElementById("submitBtn");
            var errBox = document.getElementById("formError");
            errBox.textContent = "";

            var formData = new FormData(form);
            formData.append("ajax_add_post", "1");

            btn.disabled = true;
            btn.value = "Posting...";

            fetch("community.php", {
                method: "POST",
                body: formData
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                btn.disabled = false;
                btn.value = "Post";

                if (!data.ok) {
                    errBox.textContent = data.error || "Failed to submit post.";
                    return;
                }

                var p = data.post;
                document.getElementById("previewTitle").textContent = p.title;
                document.getElementById("previewCategory").textContent = p.category;
                document.getElementById("previewUser").textContent = p.username;
                document.getElementById("previewLocation").textContent = p.location;
                document.getElementById("previewContact").textContent = p.contact;
                document.getElementById("previewDescription").textContent = p.description;

                var imgWrap = document.getElementById("previewImageWrap");
                imgWrap.innerHTML = "";
                if (p.image) {
                    var img = document.createElement("img");
                    img.src = "uploads/" + p.image;
                    img.alt = "Post Image";
                    imgWrap.appendChild(img);
                }

                document.getElementById("previewDetailLink").href = "community_detail.php?id=" + encodeURIComponent(p.id);

                var box = document.getElementById("submittedPostDetails");
                box.style.display = "block";
                box.scrollIntoView({ behavior: "smooth" });

                form.reset();
            })
            .catch(function () {
                btn.disabled = false;
                btn.value = "Post";
                errBox.textContent = "Network error while submitting post.";
            });
        });
    </script>
</body>
</html>
