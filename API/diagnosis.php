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
        if (isset($_GET['diagnosis_id'])) {
            $id   = intval($_GET['diagnosis_id']);
            $stmt = mysqli_prepare($conn, "SELECT * FROM diagnosis WHERE diagnosis_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            echo json_encode(mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)));
        } else {
            $result = mysqli_query($conn, "SELECT * FROM diagnosis");
            $rows   = [];
            while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
            echo json_encode($rows);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "INSERT INTO diagnosis (patient_id, doctor_id, diagnosis_result, prescribed_medications, symptoms_list, required_tests) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iissss", intval($data['patient_id']), intval($data['doctor_id']), $data['diagnosis_result'], $data['prescribed_medications'], $data['symptoms_list'], $data['required_tests']);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Diagnosis added", "diagnosis_id" => mysqli_insert_id($conn)]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "UPDATE diagnosis SET patient_id=?, doctor_id=?, diagnosis_result=?, prescribed_medications=?, symptoms_list=?, required_tests=? WHERE diagnosis_id=?");
        mysqli_stmt_bind_param($stmt, "iissssi", intval($data['patient_id']), intval($data['doctor_id']), $data['diagnosis_result'], $data['prescribed_medications'], $data['symptoms_list'], $data['required_tests'], intval($data['diagnosis_id']));
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Diagnosis updated"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "DELETE":
        $id   = intval($_GET['diagnosis_id']);
        $stmt = mysqli_prepare($conn, "DELETE FROM diagnosis WHERE diagnosis_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Diagnosis deleted"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;
}
?>
