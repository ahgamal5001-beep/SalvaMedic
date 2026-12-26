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
        if (isset($_GET['patient_id'])) {
            $id   = intval($_GET['patient_id']);
            $stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE patient_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            echo json_encode(mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)));
        } else {
            $result = mysqli_query($conn, "SELECT * FROM patients");
            $rows   = [];
            while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
            echo json_encode($rows);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "INSERT INTO patients (user_id, age, gender, chronic_diseases, smoking) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisss", intval($data['user_id']), intval($data['age']), $data['gender'], $data['chronic_diseases'], $data['smoking']);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Patient added", "patient_id" => mysqli_insert_id($conn)]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "UPDATE patients SET user_id=?, age=?, gender=?, chronic_diseases=?, smoking=? WHERE patient_id=?");
        mysqli_stmt_bind_param($stmt, "iisssi", intval($data['user_id']), intval($data['age']), $data['gender'], $data['chronic_diseases'], $data['smoking'], intval($data['patient_id']));
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Patient updated"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "DELETE":
        $id   = intval($_GET['patient_id']);
        $stmt = mysqli_prepare($conn, "DELETE FROM patients WHERE patient_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Patient deleted"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;
}
?>
