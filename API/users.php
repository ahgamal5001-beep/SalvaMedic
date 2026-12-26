<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    case "GET":
        if (isset($_GET['user_id'])) {
            $id   = intval($_GET['user_id']);
            $stmt = mysqli_prepare($conn, "SELECT user_id, full_name, email, role, status, created_at FROM users WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            echo json_encode(mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)));
        } else {
            $result = mysqli_query($conn, "SELECT user_id, full_name, email, role, status, created_at FROM users");
            $rows   = [];
            while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
            echo json_encode($rows);
        }
        break;

    case "POST":
        $data     = json_decode(file_get_contents("php://input"), true);
        $password = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt     = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, role, status) VALUES (?, ?, ?, ?, 'active')");
        mysqli_stmt_bind_param($stmt, "ssss", $data['full_name'], $data['email'], $password, $data['role']);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "User created", "user_id" => mysqli_insert_id($conn)]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, email=?, role=?, status=? WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $data['full_name'], $data['email'], $data['role'], $data['status'], $data['user_id']);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "User updated"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "DELETE":
        $id   = intval($_GET['user_id']);
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "User deleted"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;
}
?>
