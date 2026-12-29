<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$areas_list = [];
$area_res = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name ASC");
if ($area_res) {
    while ($a = mysqli_fetch_assoc($area_res)) {
        $areas_list[] = $a['area_name'];
    }
}

$from_area = $_GET['from_area'] ?? '';
$to_area = $_GET['to_area'] ?? '';
$route = null;
$searched = false;

if ($from_area !== '' && $to_area !== '') {
    $searched = true;
    $f = mysqli_real_escape_string($conn, $from_area);
    $t = mysqli_real_escape_string($conn, $to_area);

    if ($from_area === $to_area) {
        $route = [
            'from_area' => $from_area,
            'to_area' => $to_area,
            'buses' => 'Walking / Local Rickshaw',
            'bus_fare' => 0,
            'student_fare' => 0,
            'bike_fare' => '30 - 50 Tk',
            'car_fare' => '80 - 120 Tk',
            'same_area' => true
        ];
    } else {
        $sql = "SELECT * FROM routes
                WHERE (from_area = '$f' AND to_area = '$t')
                   OR (from_area = '$t' AND to_area = '$f')
                LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if ($res && mysqli_num_rows($res) > 0) {
            $route = mysqli_fetch_assoc($res);
            $route['from_area'] = $from_area;
            $route['to_area'] = $to_area;
            $route['same_area'] = false;
        }
    }
}

$map_url = "https://www.google.com/maps/dir/?api=1&origin=" . urlencode($from_area . ", Dhaka") . "&destination=" . urlencode($to_area . ", Dhaka");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Visit & Fare Guide</title>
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
        <h2>Visit & Transport Fare Guide</h2>
        <p>Select where you are right now and where you want to go in Dhaka.</p>

        <form method="get">
            <label>From (Current Area):</label><br>
            <select name="from_area" required>
                <option value="">-- Select Starting Area --</option>
                <?php foreach ($areas_list as $area_name) { ?>
                    <option value="<?php echo htmlspecialchars($area_name); ?>" <?php if ($from_area === $area_name) echo "selected"; ?>>
                        <?php echo htmlspecialchars($area_name); ?>
                    </option>
                <?php } ?>
            </select>
            <br><br>

            <label>To (Destination Area):</label><br>
            <select name="to_area" required>
                <option value="">-- Select Destination Area --</option>
                <?php foreach ($areas_list as $area_name) { ?>
                    <option value="<?php echo htmlspecialchars($area_name); ?>" <?php if ($to_area === $area_name) echo "selected"; ?>>
                        <?php echo htmlspecialchars($area_name); ?>
                    </option>
                <?php } ?>
            </select>
            <br><br>

            <input type="submit" value="Check Route & Fare">
            <a href="visit.php">Reset</a>
        </form>
        <br>

        <?php if ($searched) { ?>
            <?php if ($route) { ?>
                <table>
                    <tr>
                        <th>Route Info</th>
                        <th>Details</th>
                    </tr>
                    <tr>
                        <td>From → To</td>
                        <td><?php echo htmlspecialchars($route['from_area']); ?> → <?php echo htmlspecialchars($route['to_area']); ?></td>
                    </tr>
                    <tr>
                        <td>Available Buses</td>
                        <td><?php echo htmlspecialchars($route['buses']); ?></td>
                    </tr>
                    <tr>
                        <td>Regular Bus Fare</td>
                        <td><?php echo $route['same_area'] ? 'N/A' : htmlspecialchars($route['bus_fare']) . ' Tk'; ?></td>
                    </tr>
                    <tr>
                        <td>Student Fare</td>
                        <td><?php echo $route['same_area'] ? 'N/A' : htmlspecialchars($route['student_fare']) . ' Tk'; ?></td>
                    </tr>
                    <tr>
                        <td>Bike Fare (Approx.)</td>
                        <td><?php echo htmlspecialchars($route['bike_fare']); ?></td>
                    </tr>
                    <tr>
                        <td>Car / CNG Fare (Approx.)</td>
                        <td><?php echo htmlspecialchars($route['car_fare']); ?></td>
                    </tr>
                    <tr>
                        <td>Map Direction</td>
                        <td><a href="<?php echo $map_url; ?>" target="_blank">Open Route in Google Maps</a></td>
                    </tr>
                </table>
            <?php } else { ?>
                <p>No route data found for <strong><?php echo htmlspecialchars($from_area); ?></strong> to <strong><?php echo htmlspecialchars($to_area); ?></strong> yet.</p>
                <p><a href="<?php echo $map_url; ?>" target="_blank">Check Route on Google Maps</a></p>
            <?php } ?>
        <?php } ?>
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
