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
        if (isset($_GET['appointment_id'])) {
            $id   = intval($_GET['appointment_id']);
            $stmt = mysqli_prepare($conn, "SELECT * FROM appointments WHERE appointment_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            echo json_encode(mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)));
        } else {
            $result = mysqli_query($conn, "SELECT * FROM appointments ORDER BY appointment_date DESC");
            $rows   = [];
            while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
            echo json_encode($rows);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);

        // Validate required fields
        $required = ['doctor_id', 'department', 'doctor', 'patient_name', 'phone', 'appointment_date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                echo json_encode(["error" => "Missing field: $field"]);
                exit;
            }
        }

        $patient_id = intval($data['patient_id'] ?? 0);
        $doctor_id  = intval($data['doctor_id']);

        $stmt = mysqli_prepare($conn,
            "INSERT INTO appointments (patient_id, doctor_id, department, doctor, patient_name, phone, appointment_date)
             VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisssss",
            $patient_id, $doctor_id,
            $data['department'], $data['doctor'],
            $data['patient_name'], $data['phone'],
            $data['appointment_date']);

        if (mysqli_stmt_execute($stmt))
            echo json_encode(["status" => "success", "message" => "Appointment booked", "appointment_id" => mysqli_insert_id($conn)]);
        else
            echo json_encode(["status" => "error", "error" => mysqli_error($conn)]);
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn,
            "UPDATE appointments SET patient_id=?, doctor_id=?, department=?, doctor=?, patient_name=?, phone=?, appointment_date=?
             WHERE appointment_id=?");
        mysqli_stmt_bind_param($stmt, "iisssssi",
            intval($data['patient_id']), intval($data['doctor_id']),
            $data['department'], $data['doctor'],
            $data['patient_name'], $data['phone'],
            $data['appointment_date'], intval($data['appointment_id']));
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Appointment updated"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "DELETE":
        $id   = intval($_GET['appointment_id']);
        $stmt = mysqli_prepare($conn, "DELETE FROM appointments WHERE appointment_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Appointment deleted"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;
}
?>
