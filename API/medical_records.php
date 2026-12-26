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
        if (isset($_GET['record_id'])) {
            $id   = intval($_GET['record_id']);
            $stmt = mysqli_prepare($conn, "SELECT * FROM medical_records WHERE record_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            echo json_encode(mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)));
        } else {
            $result = mysqli_query($conn, "SELECT * FROM medical_records");
            $rows   = [];
            while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
            echo json_encode($rows);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "INSERT INTO medical_records (patient_id, doctor_id, diagnosis_id, test_results, `imaging/radiology`, analysis) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiisss", intval($data['patient_id']), intval($data['doctor_id']), intval($data['diagnosis_id']), $data['test_results'], $data['imaging_radiology'], $data['analysis']);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Medical record added", "record_id" => mysqli_insert_id($conn)]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "UPDATE medical_records SET patient_id=?, doctor_id=?, diagnosis_id=?, test_results=?, `imaging/radiology`=?, analysis=? WHERE record_id=?");
        mysqli_stmt_bind_param($stmt, "iiisssi", intval($data['patient_id']), intval($data['doctor_id']), intval($data['diagnosis_id']), $data['test_results'], $data['imaging_radiology'], $data['analysis'], intval($data['record_id']));
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Medical record updated"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "DELETE":
        $id   = intval($_GET['record_id']);
        $stmt = mysqli_prepare($conn, "DELETE FROM medical_records WHERE record_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Medical record deleted"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;
}
?>
