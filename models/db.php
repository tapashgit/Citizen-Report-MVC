<?php
$conn = mysqli_connect("localhost", "root", "", "issues");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>