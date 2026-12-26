<?php
session_start();

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION["role"] === "doctor") {
        header("Location: ../doctor/dashboard.php");
    } else {
        header("Location: ../booking/book_appointment.php");
    }
    exit;
}

include "../../API/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare($conn,
        "SELECT user_id, full_name, email, password, role FROM users WHERE email = ? AND status = 'active'"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $user["password"])) {

                $_SESSION["user_id"]    = $user["user_id"];
                $_SESSION["user_name"]  = $user["full_name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["role"]       = $user["role"];

                // Get patient_id if patient
                $stmt2 = mysqli_prepare($conn, "SELECT patient_id FROM patients WHERE user_id = ?");
                if ($stmt2) {
                    mysqli_stmt_bind_param($stmt2, "i", $user["user_id"]);
                    mysqli_stmt_execute($stmt2);
                    $res2 = mysqli_stmt_get_result($stmt2);
                    if ($row = mysqli_fetch_assoc($res2)) {
                        $_SESSION["patient_id"] = $row["patient_id"];
                    }
                }

                // Redirect based on role
                if ($user["role"] === "doctor") {
                    header("Location: ../doctor/dashboard.php");
                } else {
                    header("Location: ../booking/book_appointment.php");
                }
                exit;

            } else {
                $message = "❌ Wrong password";
            }
        } else {
            $message = "❌ Email not found or account inactive";
        }
    } else {
        $message = "❌ Database error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SalvaMedic</title>
    <link rel="stylesheet" href="../../css/login.css">
</head>
<body>

<div class="login-container">

    <div class="login-box">
        <h2>Welcome Back 👋</h2>
        <p class="subtitle">Login to continue to SalvaMedic</p>

        <?php if ($message !== ""): ?>
            <p class="msg"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="options">
                <label><input type="checkbox" name="remember"> Remember Me</label>
                <a href="#" class="forgot">Forgot Password?</a>
            </div>

            <button class="login-btn" type="submit">Login</button>

            <p class="signup-text">
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

        </form>
    </div>

    <div class="login-image">
        <img src="../../img/doc.jpg" alt="Doctor">
    </div>

</div>

</body>
</html>