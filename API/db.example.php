<?php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "consultation3"; // your database name

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die(json_encode(["error" => "Database connection failed: " . mysqli_connect_error()]));
}

mysqli_set_charset($conn, "utf8mb4");
?>
