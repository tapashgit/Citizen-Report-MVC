<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    exit();
}

include(__DIR__ . "/../models/db.php");

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search != "") {
    $s = mysqli_real_escape_string($conn, $search);
    $sql = "SELECT * FROM areas WHERE area_name LIKE '%$s%' OR safety_level LIKE '%$s%' OR description LIKE '%$s%' ORDER BY area_name ASC";
} else {
    $sql = "SELECT * FROM areas ORDER BY area_name ASC";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $map_url = "https://www.google.com/maps/search/?api=1&query=" . urlencode($row['area_name'] . ", Dhaka");
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['area_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['safety_level']) . "</td>";
        echo "<td><a href='" . $map_url . "' target='_blank'>Open in Google Maps</a></td>";
        echo "<td><a href='area_detail.php?id=" . (int)$row['id'] . "'>View Details</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No area found.</td></tr>";
}
?>
