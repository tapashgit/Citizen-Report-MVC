<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$search = "";
if (isset($_GET['search']) && trim($_GET['search']) != "") {
    $search = trim($_GET['search']);
    $s = mysqli_real_escape_string($conn, $search);
    $sql = "SELECT * FROM areas WHERE area_name LIKE '%$s%' OR safety_level LIKE '%$s%' OR description LIKE '%$s%' ORDER BY area_name ASC";
} else {
    $sql = "SELECT * FROM areas ORDER BY area_name ASC";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Area Safety & Visiting</title>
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
    <a href="about.php">About</a>
    <a href="profile.php">My Profile</a>
    <a href="login.php?logout=1">Logout</a>
</div>


    <div class="section">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Area Safety & Visiting</h2>
            <a href="visit.php" style="background-color: #0b5e2e; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold;">Visit & Fare Guide</a>
        </div>

        <p>Search areas in Dhaka to check safety details, emergency numbers, and Google Maps location.</p>

        <form method="get" onsubmit="return false;">
            <input type="text" id="areaSearchBox" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search area name (e.g. Kuril, Farmgate, Bashundhara)">
            <br><br>
            <input type="submit" value="Search" onclick="loadAreas();">
            <a href="areas.php">Reset</a>
        </form>
        <br>

        <table>
            <tr>
                <th>Area Name</th>
                <th>Safety Level</th>
                <th>Location</th>
                <th>Action</th>
            </tr>
            <tbody id="areaRows">
                <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) {
                        $map_url = "https://www.google.com/maps/search/?api=1&query=" . urlencode($row['area_name'] . ", Dhaka");
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['area_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['safety_level']); ?></td>
                            <td><a href="<?php echo $map_url; ?>" target="_blank">Open in Google Maps</a></td>
                            <td><a href="area_detail.php?id=<?php echo (int)$row['id']; ?>">View Details</a></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4">No area found.</td>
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
    function loadAreas() {
        var q = document.getElementById("areaSearchBox").value;
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "search_areas.php?search=" + encodeURIComponent(q), true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                document.getElementById("areaRows").innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    }

    document.getElementById("areaSearchBox").onkeyup = loadAreas;
    </script>
</body>
</html>
