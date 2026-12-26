<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../booking/book_appointment.php");
    exit;
}

include "../../API/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first_name       = trim($_POST['first_name']);
    $last_name        = trim($_POST['last_name']);
    $full_name        = $first_name . " " . $last_name;
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role_input       = $_POST['role'] ?? 'patient';
    $role_input       = in_array($role_input, ['patient','doctor']) ? $role_input : 'patient';

    // Doctor fields
    $specialty        = trim($_POST['specialty'] ?? '');
    $experience       = intval($_POST['experience_years'] ?? 0);
    $clinic           = trim($_POST['clinic_address'] ?? '');
    $fee              = floatval($_POST['consultation_fee'] ?? 0);
    $working_days     = trim($_POST['working_days'] ?? '');
    $hours_from       = $_POST['working_hours_from'] ?? '09:00';
    $hours_to         = $_POST['working_hours_to']   ?? '17:00';

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $message = "❌ Please fill in all fields";
    } elseif ($password !== $confirm_password) {
        $message = "❌ Passwords do not match";
    } elseif (strlen($password) < 6) {
        $message = "❌ Password must be at least 6 characters";
    } elseif ($role_input === 'doctor' && empty($specialty)) {
        $message = "❌ Please enter your specialty";
    } else {
        $check = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $message = "❌ Email already registered";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role   = $role_input;
            $status = "active";

            $stmt = mysqli_prepare($conn,
                "INSERT INTO users (full_name, email, password, role, status) VALUES (?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "sssss", $full_name, $email, $hashed_password, $role, $status);

            if (mysqli_stmt_execute($stmt)) {
                $new_user_id = mysqli_insert_id($conn);

                if ($role === 'patient') {
                    $stmt2 = mysqli_prepare($conn, "INSERT INTO patients (user_id) VALUES (?)");
                    mysqli_stmt_bind_param($stmt2, "i", $new_user_id);
                    mysqli_stmt_execute($stmt2);
                }

                if ($role === 'doctor') {
                    $stmt3 = mysqli_prepare($conn,
                        "INSERT INTO doctors (full_name, specialty, experience_years, clinic_address, consultation_fee, working_days, working_hours_from, working_hours_to, rating)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0.0)"
                    );
                    mysqli_stmt_bind_param($stmt3, "ssisssss",
                        $full_name, $specialty, $experience, $clinic,
                        $fee, $working_days, $hours_from, $hours_to
                    );
                    mysqli_stmt_execute($stmt3);
                }

                header("Location: login.php?registered=1");
                exit;
            } else {
                $message = "❌ Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SalvaMedic</title>
    <link rel="stylesheet" href="../../css/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .doctor-fields {
            display: none;
            background: #f0f7ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 12px;
            padding: 18px;
            margin-top: 10px;
        }
        .doctor-fields.show { display: block; }
        .doctor-fields h4 {
            font-size: 14px; font-weight: 700;
            color: #1d4ed8; margin-bottom: 14px;
        }
        .doctor-fields .input-group { margin-bottom: 12px; }
        .doctor-fields label { font-size: 13px; font-weight: 600; color: #374151; display: block; margin-bottom: 5px; }
        .doctor-fields input,
        .doctor-fields select {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            font-size: 14px; font-family: inherit; outline: none;
        }
        .doctor-fields input:focus,
        .doctor-fields select:focus { border-color: #2c5aa0; }
        .dr-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .role-select {
            width: 100%; padding: 12px 14px;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            font-size: 14px; font-family: inherit; outline: none; background: white;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-box">

        <h2>Create Account 👤</h2>
        <p class="subtitle">Join SalvaMedic and get started</p>

        <?php if ($message !== ""): ?>
            <p class="msg error"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <div class="row">
                <div class="input-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" placeholder="Enter first name" required
                           value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
                </div>
                <div class="input-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" placeholder="Enter last name" required
                           value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
                </div>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="row">
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min 6 characters" required>
                </div>
                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Re-enter password" required>
                </div>
            </div>

            <!-- Role Selection -->
            <div class="input-group">
                <label>Account Type</label>
                <select name="role" id="roleSelect" class="role-select" onchange="toggleDoctorFields(this.value)" required>
                    <option value="patient" <?= (($_POST['role'] ?? '') === 'patient') ? 'selected' : '' ?>>🧑‍⚕️ Patient — مريض</option>
                    <option value="doctor"  <?= (($_POST['role'] ?? '') === 'doctor')  ? 'selected' : '' ?>>👨‍⚕️ Doctor — طبيب</option>
                </select>
            </div>

            <!-- Doctor Fields (shown only when Doctor is selected) -->
            <div class="doctor-fields <?= (($_POST['role'] ?? '') === 'doctor') ? 'show' : '' ?>" id="doctorFields">
                <h4><i class="fas fa-user-md"></i> Doctor Information</h4>

                <div class="input-group">
                    <label>Specialty — التخصص *</label>
                    <select name="specialty">
                        <option value="">-- Select Specialty --</option>
                        <?php
                        $specs = ['Cardiology','Neurology','Orthopedics','Pediatrics','Dermatology','Ophthalmology','Dentistry','Surgery'];
                        foreach ($specs as $s):
                            $sel = (($_POST['specialty'] ?? '') === $s) ? 'selected' : '';
                        ?>
                        <option value="<?= $s ?>" <?= $sel ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="dr-row">
                    <div class="input-group">
                        <label>Experience (years) — سنوات الخبرة</label>
                        <input type="number" name="experience_years" min="0" max="60"
                               placeholder="e.g. 5"
                               value="<?= htmlspecialchars($_POST['experience_years'] ?? '') ?>">
                    </div>
                    <div class="input-group">
                        <label>Consultation Fee — رسوم الكشف</label>
                        <input type="number" name="consultation_fee" min="0" step="0.5"
                               placeholder="e.g. 300"
                               value="<?= htmlspecialchars($_POST['consultation_fee'] ?? '') ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label>Clinic Address — عنوان العيادة</label>
                    <input type="text" name="clinic_address" placeholder="e.g. Cairo, Nasr City"
                           value="<?= htmlspecialchars($_POST['clinic_address'] ?? '') ?>">
                </div>

                <div class="input-group">
                    <label>Working Days — أيام العمل</label>
                    <input type="text" name="working_days" placeholder="e.g. Sunday to Thursday"
                           value="<?= htmlspecialchars($_POST['working_days'] ?? '') ?>">
                </div>

                <div class="dr-row">
                    <div class="input-group">
                        <label>From — من الساعة</label>
                        <input type="time" name="working_hours_from"
                               value="<?= htmlspecialchars($_POST['working_hours_from'] ?? '09:00') ?>">
                    </div>
                    <div class="input-group">
                        <label>To — حتى الساعة</label>
                        <input type="time" name="working_hours_to"
                               value="<?= htmlspecialchars($_POST['working_hours_to'] ?? '17:00') ?>">
                    </div>
                </div>
            </div>

            <button class="register-btn" type="submit">Create Account</button>
            <p class="login-text">Already have an account? <a href="login.php">Login</a></p>

        </form>
    </div>

    <div class="register-image">
        <img src="../../img/doc.jpg" alt="Doctor">
    </div>
</div>

<script>
function toggleDoctorFields(role) {
    const fields = document.getElementById('doctorFields');
    if (role === 'doctor') {
        fields.classList.add('show');
        fields.querySelectorAll('select[name="specialty"]').forEach(el => el.required = true);
    } else {
        fields.classList.remove('show');
        fields.querySelectorAll('select[name="specialty"]').forEach(el => el.required = false);
    }
}
// Init on page load in case of POST error
toggleDoctorFields(document.getElementById('roleSelect').value);
</script>

</body>
</html>