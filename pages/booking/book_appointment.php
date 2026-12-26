<?php
session_start();
include "../../API/db.php";

if (!isset($_SESSION["user_id"])) {
    // Save doctor params so we can restore after login
    if (!empty($_GET["doctor_id"])) {
        $_SESSION["pending_doctor_id"] = intval($_GET["doctor_id"]);
        $_SESSION["pending_doctor"]    = htmlspecialchars($_GET["doctor"] ?? "");
        $_SESSION["pending_dept"]      = htmlspecialchars($_GET["dept"]   ?? "");
    }
    header("Location: ../auth/login.php");
    exit;
}

// Restore doctor params from session if coming back after login
if (empty($_GET["doctor_id"]) && !empty($_SESSION["pending_doctor_id"])) {
    $_GET["doctor_id"] = $_SESSION["pending_doctor_id"];
    $_GET["doctor"]    = $_SESSION["pending_doctor"];
    $_GET["dept"]      = $_SESSION["pending_dept"];
    unset($_SESSION["pending_doctor_id"], $_SESSION["pending_doctor"], $_SESSION["pending_dept"]);
}

$msg         = "";
$user_name   = htmlspecialchars($_SESSION["user_name"] ?? "Patient");
$patient_id  = $_SESSION["patient_id"] ?? null;

// If patient_id not in session, fetch from DB
if (!$patient_id && isset($_SESSION["user_id"])) {
    $stmt_p = mysqli_prepare($conn, "SELECT patient_id FROM patients WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt_p, "i", $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt_p);
    $res_p = mysqli_stmt_get_result($stmt_p);
    if ($row_p = mysqli_fetch_assoc($res_p)) {
        $patient_id = $row_p["patient_id"];
        $_SESSION["patient_id"] = $patient_id;
    }
}

// Pre-fill from doctor page
$pre_doctor_id = intval($_GET["doctor_id"] ?? 0);
$pre_doctor    = htmlspecialchars($_GET["doctor"]  ?? "");
$pre_dept      = htmlspecialchars($_GET["dept"]    ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!$patient_id) {
        $msg = "error_no_patient";
    } else {
        $department = trim($_POST["department"]);
        $doctor_id  = intval($_POST["doctor_id"]);
        $doctorName = trim($_POST["doctor"]);
        $patient    = trim($_POST["patient_name"]);
        $phone      = trim($_POST["phone"]);
        $date       = $_POST["appointment_date"];

        $stmt = mysqli_prepare($conn,
            "INSERT INTO appointments (patient_id, doctor_id, department, doctor, patient_name, phone, appointment_date)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iisssss",
                $patient_id, $doctor_id,
                $department, $doctorName,
                $patient, $phone, $date
            );
            $msg = mysqli_stmt_execute($stmt) ? "success" : "error";
        } else {
            $msg = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" href="img/logo.jpg" type="image/jpeg" />
    <title>Book Appointment - SalvaMedic</title>
    <link rel="stylesheet" href="../../css/booking.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="appointment-container">

    <!-- Side Panel -->
    <div class="left-side">
        <div class="side-panel">
            <div class="logo">
                <i class="fas fa-stethoscope"></i>
                <span>SalvaMedic</span>
            </div>

            <p class="welcome-user">Welcome, <?= $user_name ?>!</p>

            <h1>Book Your Medical Appointment</h1>
            <p>Easy booking and access to premium healthcare anytime, anywhere.</p>

            <ul class="features-list">
                <li>
                    <div class="feature-icon"><i class="fas fa-clipboard-list"></i></div>
                    <div class="feature-text">
                        <h3>Choose Department</h3>
                        <p>Select from specialized medical departments</p>
                    </div>
                </li>
                <li>
                    <div class="feature-icon"><i class="fas fa-user-md"></i></div>
                    <div class="feature-text">
                        <h3>Select Your Doctor</h3>
                        <p>View doctor profiles and choose the right one</p>
                    </div>
                </li>
                <li>
                    <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="feature-text">
                        <h3>Set Your Appointment</h3>
                        <p>Choose the date that works best for you</p>
                    </div>
                </li>
                <li>
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <div class="feature-text">
                        <h3>Instant Confirmation</h3>
                        <p>Receive booking confirmation</p>
                    </div>
                </li>
            </ul>

            <a href="../auth/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="right-side">
        <div class="form-panel">
            <div class="form-header">
                <h2>Book Appointment</h2>
                <a href="../../index.php" class="back-home"><i class="fas fa-home"></i> Home</a>
            </div>

            <?php if ($msg === "success"): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    Appointment booked successfully! We will contact you to confirm.
                </div>
            <?php elseif ($msg === "error"): ?>
                <div class="alert-error">
                    <i class="fas fa-times-circle"></i>
                    Something went wrong. Please try again.
                </div>
            <?php elseif ($msg === "error_no_patient"): ?>
                <div class="alert-error">
                    <i class="fas fa-times-circle"></i>
                    Patient profile not found. Please contact support.
                </div>
            <?php endif; ?>

            <form method="POST" action="book_appointment.php" id="appointmentForm">

                <!-- Department -->
                <div class="form-group">
                    <label class="form-label required">Select Department</label>
                    <div class="input-container">
                        <select id="department" name="department" class="form-select" required>
                            <option value="" disabled <?= $pre_dept ? '' : 'selected' ?>>Select Medical Department</option>
                            <?php
                            $depts = [
                                'Cardiology'    => 'Cardiology',
                                'Neurology'     => 'Neurology',
                                'Orthopedics'   => 'Orthopedics',
                                'Pediatrics'    => 'Pediatrics',
                                'Dermatology'   => 'Dermatology',
                                'Ophthalmology' => 'Ophthalmology',
                                'Dentistry'     => 'Dentistry',
                                'Surgery'       => 'Surgery',
                            ];
                            foreach ($depts as $val => $label):
                                $sel = ($pre_dept === $val) ? 'selected' : '';
                            ?>
                            <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fas fa-clinic-medical input-icon"></i>
                    </div>
                </div>

                <!-- Doctor -->
                <div class="form-group">
                    <label class="form-label required">Select Doctor</label>
                    <div class="input-container">
                        <select id="doctorSelect" name="doctor" class="form-select" required>
                            <?php if ($pre_doctor): ?>
                            <option value="<?= $pre_doctor ?>" data-id="<?= $pre_doctor_id ?>" selected><?= $pre_doctor ?></option>
                            <?php else: ?>
                            <option value="" disabled selected>Select department first</option>
                            <?php endif; ?>
                        </select>
                        <input type="hidden" id="doctor_id" name="doctor_id" value="<?= $pre_doctor_id ?>">
                        <i class="fas fa-user-md input-icon"></i>
                    </div>
                </div>

                <!-- Patient Name -->
                <div class="form-group">
                    <label class="form-label required">Full Name</label>
                    <div class="input-container">
                        <input type="text" id="name" name="patient_name" class="form-input"
                               placeholder="Enter your full name" required>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label class="form-label required">Phone Number</label>
                    <div class="input-container">
                        <input type="tel" id="phone" name="phone" class="form-input"
                               placeholder="Example: 01XXXXXXXXX" required>
                        <i class="fas fa-phone input-icon"></i>
                    </div>
                </div>

                <!-- Date -->
                <div class="form-group">
                    <label class="form-label required">Appointment Date</label>
                    <div class="input-container">
                        <input type="date" id="date" name="appointment_date" class="form-input" required>
                        <i class="fas fa-calendar-alt input-icon"></i>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <span id="btn-text">Book Appointment</span>
                    <i class="fas fa-paper-plane"></i>
                </button>

            </form>
        </div>
    </div>

</div>

<script>
// Set minimum date to tomorrow
const dateInput = document.getElementById('date');
const tomorrow  = new Date();
tomorrow.setDate(tomorrow.getDate() + 1);
dateInput.min   = tomorrow.toISOString().split('T')[0];
dateInput.value = tomorrow.toISOString().split('T')[0];

// Load doctors dynamically when department changes
document.getElementById('department').addEventListener('change', function () {
    const specialty    = this.value;
    const doctorSelect = document.getElementById('doctorSelect');

    doctorSelect.innerHTML = '<option disabled selected>Loading...</option>';

    fetch(`../../API/doctors.php?specialty=${encodeURIComponent(specialty)}`)
        .then(r => r.json())
        .then(data => {
            doctorSelect.innerHTML = '<option value="" disabled selected>Select Doctor</option>';

            if (!data || data.length === 0) {
                doctorSelect.innerHTML += '<option disabled>No doctors available for this department</option>';
                return;
            }

            data.forEach(doctor => {
                const opt      = document.createElement('option');
                // Handle both 'full_name' and 'Full Name' column variants
                const name     = doctor.full_name || doctor['Full Name'] || 'Dr. Unknown';
                opt.value      = name;
                opt.dataset.id = doctor.doctor_id;
                opt.textContent = name;
                doctorSelect.appendChild(opt);
            });
        })
        .catch(() => {
            doctorSelect.innerHTML = '<option disabled>Error loading doctors</option>';
        });
});

// When doctor changes, also set the hidden doctor_id
document.getElementById('doctorSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    document.getElementById('doctor_id').value = selected.dataset.id || 0;
});

// Phone validation (Egyptian format)
document.getElementById('phone').addEventListener('input', function () {
    const phoneRegex = /^(01)[0-9]{9}$/;
    this.style.borderColor = (this.value && !phoneRegex.test(this.value)) ? '#d93025' : '';
});

// Auto-trigger: if came from doctor page, fire the change event to load doctors list
const preDept   = <?= json_encode($pre_dept) ?>;
const preDoctorId = <?= json_encode($pre_doctor_id) ?>;
const preDoctor = <?= json_encode($pre_doctor) ?>;

if (preDept) {
    const deptSelect = document.getElementById('department');
    // Trigger fetch so dropdown is populated
    fetch(`../../API/doctors.php?specialty=${encodeURIComponent(preDept)}`)
        .then(r => r.json())
        .then(data => {
            const doctorSelect = document.getElementById('doctorSelect');
            doctorSelect.innerHTML = '<option value="" disabled>Select Doctor</option>';
            data.forEach(doctor => {
                const name = doctor.full_name || doctor['Full Name'] || '';
                const opt  = document.createElement('option');
                opt.value       = name;
                opt.dataset.id  = doctor.doctor_id;
                opt.textContent = name;
                if (doctor.doctor_id == preDoctorId) opt.selected = true;
                doctorSelect.appendChild(opt);
            });
            // Also update hidden field
            document.getElementById('doctor_id').value = preDoctorId;
        });
}
</script>

</body>
</html>