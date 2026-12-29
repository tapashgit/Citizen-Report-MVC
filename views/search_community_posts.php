<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    exit();
}

include(__DIR__ . "/../models/db.php");

$category = trim($_GET['category'] ?? '');
$q = trim($_GET['q'] ?? '');

$conditions = [];

if ($category !== '' && $category !== 'All') {
    $c_safe = mysqli_real_escape_string($conn, $category);
    $conditions[] = "category = '$c_safe'";
}

if ($q !== '') {
    $q_safe = mysqli_real_escape_string($conn, $q);
    $conditions[] = "(title LIKE '%$q_safe%' OR location LIKE '%$q_safe%')";
}

$sql = "SELECT * FROM community_posts";
if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY id DESC";

$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    while ($p = mysqli_fetch_assoc($res)) {
        $id = (int)$p['id'];
        echo "<tr>";
        echo "<td>" . $id . "</td>";
        echo "<td>" . htmlspecialchars($p['category']) . "</td>";
        echo "<td>" . htmlspecialchars($p['title']) . "</td>";
        echo "<td>" . htmlspecialchars($p['location']) . "</td>";
        echo "<td>" . htmlspecialchars($p['username']) . "</td>";
        echo "<td>" . htmlspecialchars($p['contact']) . "</td>";
        echo "<td><a href=\"community_detail.php?id=" . $id . "\">View / Comment</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan=\"7\">No matching community posts found.</td></tr>";
}
