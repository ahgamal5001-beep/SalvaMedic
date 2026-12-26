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
        if (isset($_GET['doctor_id'])) {
            $id   = intval($_GET['doctor_id']);
            $stmt = mysqli_prepare($conn, "SELECT * FROM doctors WHERE doctor_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            echo json_encode(mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)));

        } elseif (isset($_GET['specialty'])) {
            $specialty = trim($_GET['specialty']);
            $stmt      = mysqli_prepare($conn, "SELECT * FROM doctors WHERE LOWER(specialty) = LOWER(?)");
            mysqli_stmt_bind_param($stmt, "s", $specialty);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $rows   = [];
            while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
            echo json_encode($rows);

        } else {
            $result = mysqli_query($conn, "SELECT * FROM doctors");
            $rows   = [];
            while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
            echo json_encode($rows);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "INSERT INTO doctors (full_name, specialty, experience_years, clinic_address, consultation_fee, working_days, working_hours_from, working_hours_to, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssisssssl",
            $data['full_name'], $data['specialty'], $data['experience_years'],
            $data['clinic_address'], $data['consultation_fee'], $data['working_days'],
            $data['working_hours_from'], $data['working_hours_to'], $data['rating']);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Doctor added", "doctor_id" => mysqli_insert_id($conn)]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = mysqli_prepare($conn, "UPDATE doctors SET full_name=?, specialty=?, experience_years=?, clinic_address=?, consultation_fee=?, working_days=?, working_hours_from=?, working_hours_to=?, rating=? WHERE doctor_id=?");
        mysqli_stmt_bind_param($stmt, "ssisssssi",
            $data['full_name'], $data['specialty'], $data['experience_years'],
            $data['clinic_address'], $data['consultation_fee'], $data['working_days'],
            $data['working_hours_from'], $data['working_hours_to'], $data['rating'], $data['doctor_id']);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Doctor updated"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;

    case "DELETE":
        $id   = intval($_GET['doctor_id']);
        $stmt = mysqli_prepare($conn, "DELETE FROM doctors WHERE doctor_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt))
            echo json_encode(["message" => "Doctor deleted"]);
        else
            echo json_encode(["error" => mysqli_error($conn)]);
        break;
}
?>
