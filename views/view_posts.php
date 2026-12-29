<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$posts_res = mysqli_query($conn, "SELECT * FROM community_posts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - View Community Posts</title>
    <link rel="stylesheet" href="../views/style.css">
    <style>
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 16px;
        }
        .filter-bar select,
        .filter-bar input[type="text"] {
            padding: 8px 10px;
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
            <h2>Community Posts</h2>
            <a href="community.php" style="background-color: #0b5e2e; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold;">Create Post</a>
        </div>
        <br>

        <div class="filter-bar">
            <select id="categoryFilter">
                <option value="All">All Categories</option>
                <option value="Help Needed">Help Needed</option>
                <option value="Lost & Found">Lost & Found</option>
                <option value="Free Donation">Free Donation</option>
            </select>

            <input type="text" id="searchInput" placeholder="Search by title or location (e.g. Kuril, Books)">

            <button type="button" id="resetBtn">Reset</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Posted By</th>
                    <th>Contact</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="postsBody">
                <?php if ($posts_res && mysqli_num_rows($posts_res) > 0) { ?>
                    <?php while ($p = mysqli_fetch_assoc($posts_res)) { ?>
                        <tr>
                            <td><?php echo (int)$p['id']; ?></td>
                            <td><?php echo htmlspecialchars($p['category']); ?></td>
                            <td><?php echo htmlspecialchars($p['title']); ?></td>
                            <td><?php echo htmlspecialchars($p['location']); ?></td>
                            <td><?php echo htmlspecialchars($p['username']); ?></td>
                            <td><?php echo htmlspecialchars($p['contact']); ?></td>
                            <td><a href="community_detail.php?id=<?php echo (int)$p['id']; ?>">View / Comment</a></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="7">No community posts found.</td>
                    </tr>
                <?php } ?>
            </tbody>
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
        var categoryEl = document.getElementById("categoryFilter");
        var searchEl = document.getElementById("searchInput");
        var resetEl = document.getElementById("resetBtn");
        var bodyEl = document.getElementById("postsBody");
        var timer = null;

        function fetchPosts() {
            var cat = encodeURIComponent(categoryEl.value);
            var q = encodeURIComponent(searchEl.value.trim());

            fetch("search_community_posts.php?category=" + cat + "&q=" + q)
                .then(function (res) { return res.text(); })
                .then(function (html) {
                    bodyEl.innerHTML = html;
                });
        }

        categoryEl.addEventListener("change", fetchPosts);

        searchEl.addEventListener("keyup", function () {
            clearTimeout(timer);
            timer = setTimeout(fetchPosts, 200);
        });

        resetEl.addEventListener("click", function () {
            categoryEl.value = "All";
            searchEl.value = "";
            fetchPosts();
        });
    </script>
</body>
</html>
