<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../../API/db.php";

$user_id    = $_SESSION['user_id'];
$user_name  = htmlspecialchars($_SESSION['user_name']);
$patient_id = $_SESSION['patient_id'] ?? null;

// If patient_id not in session, fetch from DB
if (!$patient_id) {
    $stmt_p = mysqli_prepare($conn, "SELECT patient_id FROM patients WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt_p, "i", $user_id);
    mysqli_stmt_execute($stmt_p);
    $res_p = mysqli_stmt_get_result($stmt_p);
    if ($row_p = mysqli_fetch_assoc($res_p)) {
        $patient_id = $row_p['patient_id'];
        $_SESSION['patient_id'] = $patient_id;
    }
}

// Get patient info
$patient = [];
if ($patient_id) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE patient_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $patient = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// Get appointments
$appointments = [];
if ($patient_id) {
    $stmt = mysqli_prepare($conn,
        "SELECT a.*, d.specialty FROM appointments a
         LEFT JOIN doctors d ON a.doctor_id = d.doctor_id
         WHERE a.patient_id = ? ORDER BY a.appointment_date DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $appointments = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Get diagnosis
$diagnoses = [];
if ($patient_id) {
    $stmt = mysqli_prepare($conn,
        "SELECT dg.*, d.full_name as doctor_name, d.specialty FROM diagnosis dg
         LEFT JOIN doctors d ON dg.doctor_id = d.doctor_id
         WHERE dg.patient_id = ? ORDER BY dg.diagnosis_date DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $diagnoses = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Get medical records
$records = [];
if ($patient_id) {
    $stmt = mysqli_prepare($conn,
        "SELECT mr.*, d.full_name as doctor_name FROM medical_records mr
         LEFT JOIN doctors d ON mr.doctor_id = d.doctor_id
         WHERE mr.patient_id = ? ORDER BY mr.record_date DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $records = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

$upcoming = array_filter($appointments, fn($a) => $a['appointment_date'] >= date('Y-m-d'));
$past      = array_filter($appointments, fn($a) => $a['appointment_date'] < date('Y-m-d'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - SalvaMedic</title>
     <link rel="icon" href="img/logo.jpg" type="image/jpeg" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4ff; color: #1e293b; }

        /* Header */
        .header {
            background: linear-gradient(90deg, #1f2278, #2c5aa0);
            color: white; padding: 16px 28px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .header h1 { font-size: 20px; font-weight: 700; }
        .header-right { display: flex; align-items: center; gap: 14px; }
        .header a {
            color: rgba(255,255,255,0.85); text-decoration: none;
            font-size: 13px; padding: 7px 14px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 8px; transition: 0.2s;
        }
        .header a:hover { background: rgba(255,255,255,0.15); color: white; }

        /* Layout */
        .container { max-width: 1100px; margin: 0 auto; padding: 28px 20px; }

        /* Welcome */
        .welcome {
            background: white; border-radius: 16px;
            padding: 24px 28px; margin-bottom: 24px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .welcome h2 { font-size: 22px; color: #1f2278; margin-bottom: 4px; }
        .welcome p  { font-size: 13px; color: #64748b; }
        .book-btn {
            background: linear-gradient(135deg, #1f2278, #2c5aa0);
            color: white; text-decoration: none;
            padding: 11px 22px; border-radius: 10px;
            font-size: 14px; font-weight: 600;
            display: flex; align-items: center; gap: 7px;
            white-space: nowrap;
        }
        .book-btn:hover { opacity: 0.88; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: white; border-radius: 14px;
            padding: 20px 22px; text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-card .icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin: 0 auto 10px;
        }
        .stat-card h3 { font-size: 28px; font-weight: 700; color: #1f2278; }
        .stat-card p  { font-size: 12px; color: #64748b; margin-top: 2px; }
        .icon.blue   { background: #e8f0fe; color: #2c5aa0; }
        .icon.green  { background: #e8fdf0; color: #16a34a; }
        .icon.purple { background: #f3e8ff; color: #7c3aed; }

        /* Tabs */
        .tabs { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
        .tab {
            padding: 9px 20px; border-radius: 10px; border: none;
            font-size: 13px; font-weight: 600; cursor: pointer;
            font-family: inherit; transition: 0.2s;
            background: white; color: #64748b;
        }
        .tab.active { background: #1f2278; color: white; }
        .tab:hover:not(.active) { background: #e8f0fe; color: #1f2278; }

        /* Tab content */
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Cards */
        .card {
            background: white; border-radius: 14px;
            padding: 20px 22px; margin-bottom: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex; align-items: flex-start; gap: 16px;
        }
        .card-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .card-icon.blue   { background: #e8f0fe; color: #2c5aa0; }
        .card-icon.green  { background: #e8fdf0; color: #16a34a; }
        .card-icon.orange { background: #fff7ed; color: #ea580c; }
        .card-body { flex: 1; }
        .card-body h4 { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
        .card-body p  { font-size: 13px; color: #64748b; line-height: 1.6; }
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge.upcoming { background: #e8f0fe; color: #1d4ed8; }
        .badge.past     { background: #f1f5f9; color: #64748b; }
        .badge.done     { background: #e8fdf0; color: #16a34a; }

        .empty {
            text-align: center; padding: 50px 20px;
            color: #94a3b8; font-size: 14px;
        }
        .empty i { font-size: 40px; margin-bottom: 12px; display: block; }

        @media (max-width: 640px) {
            .stats { grid-template-columns: 1fr 1fr; }
            .welcome { flex-direction: column; gap: 14px; }
        }
    </style>
</head>
<body>

<div class="header">
    <h1><i class="fas fa-heartbeat" style="margin-left:8px"></i> SalvaMedic</h1>
    <div class="header-right">
        <span style="font-size:13px">أهلاً، <?= $user_name ?></span>
        <a href="../../index.php"><i class="fas fa-home"></i> الرئيسية</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </div>
</div>

<div class="container">

    <!-- Welcome -->
    <div class="welcome">
        <div>
            <h2>أهلاً، <?= $user_name ?> 👋</h2>
            <p>تقدر تشوف حجوزاتك وسجلاتك الطبية من هنا</p>
        </div>
        <a href="../booking/book_appointment.php" class="book-btn">
            <i class="fas fa-calendar-plus"></i> حجز موعد جديد
        </a>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="icon blue"><i class="fas fa-calendar-check"></i></div>
            <h3><?= count($upcoming) ?></h3>
            <p>مواعيد قادمة</p>
        </div>
        <div class="stat-card">
            <div class="icon green"><i class="fas fa-diagnoses"></i></div>
            <h3><?= count($diagnoses) ?></h3>
            <p>تشخيصات</p>
        </div>
        <div class="stat-card">
            <div class="icon purple"><i class="fas fa-file-medical"></i></div>
            <h3><?= count($records) ?></h3>
            <p>سجلات طبية</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab active" onclick="showTab('appointments')">
            <i class="fas fa-calendar"></i> مواعيدي
        </button>
        <button class="tab" onclick="showTab('diagnoses')">
            <i class="fas fa-diagnoses"></i> تشخيصاتي
        </button>
        <button class="tab" onclick="showTab('records')">
            <i class="fas fa-file-medical"></i> سجلاتي الطبية
        </button>
    </div>

    <!-- Appointments Tab -->
    <div id="tab-appointments" class="tab-panel active">

        <?php if (count($upcoming) > 0): ?>
        <p style="font-size:13px;font-weight:700;color:#1f2278;margin-bottom:10px;">المواعيد القادمة</p>
        <?php foreach ($upcoming as $a): ?>
        <div class="card">
            <div class="card-icon blue"><i class="fas fa-calendar-alt"></i></div>
            <div class="card-body">
                <h4><?= htmlspecialchars($a['doctor']) ?> <span class="badge upcoming">قادم</span></h4>
                <p>
                    <i class="fas fa-stethoscope" style="margin-left:4px"></i> <?= htmlspecialchars($a['department']) ?> &nbsp;|&nbsp;
                    <i class="fas fa-calendar" style="margin-left:4px"></i> <?= $a['appointment_date'] ?> &nbsp;|&nbsp;
                    <i class="fas fa-phone" style="margin-left:4px"></i> <?= htmlspecialchars($a['phone']) ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>

        <?php if (count($past) > 0): ?>
        <p style="font-size:13px;font-weight:700;color:#64748b;margin:16px 0 10px;">مواعيد سابقة</p>
        <?php foreach ($past as $a): ?>
        <div class="card">
            <div class="card-icon" style="background:#f1f5f9;color:#94a3b8"><i class="fas fa-calendar-check"></i></div>
            <div class="card-body">
                <h4><?= htmlspecialchars($a['doctor']) ?> <span class="badge past">منتهي</span></h4>
                <p>
                    <i class="fas fa-stethoscope" style="margin-left:4px"></i> <?= htmlspecialchars($a['department']) ?> &nbsp;|&nbsp;
                    <i class="fas fa-calendar" style="margin-left:4px"></i> <?= $a['appointment_date'] ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>

        <?php if (count($appointments) === 0): ?>
        <div class="empty">
            <i class="fas fa-calendar-times"></i>
            <p>مفيش مواعيد لحد دلوقتي</p>
            <a href="../booking/book_appointment.php" class="book-btn" style="display:inline-flex;margin-top:14px">احجز موعد</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Diagnoses Tab -->
    <div id="tab-diagnoses" class="tab-panel">
        <?php if (count($diagnoses) > 0): ?>
        <?php foreach ($diagnoses as $d): ?>
        <div class="card">
            <div class="card-icon green"><i class="fas fa-diagnoses"></i></div>
            <div class="card-body">
                <h4><?= htmlspecialchars($d['doctor_name'] ?? 'طبيب') ?> <span class="badge done"><?= htmlspecialchars($d['specialty'] ?? '') ?></span></h4>
                <p><strong>التشخيص:</strong> <?= nl2br(htmlspecialchars($d['diagnosis_result'] ?? '-')) ?></p>
                <?php if ($d['prescribed_medications']): ?>
                <p style="margin-top:6px"><strong>الأدوية:</strong> <?= htmlspecialchars($d['prescribed_medications']) ?></p>
                <?php endif; ?>
                <p style="margin-top:6px;color:#94a3b8;font-size:12px"><i class="fas fa-clock"></i> <?= $d['diagnosis_date'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <div class="empty">
            <i class="fas fa-notes-medical"></i>
            <p>مفيش تشخيصات لحد دلوقتي</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Records Tab -->
    <div id="tab-records" class="tab-panel">
        <?php if (count($records) > 0): ?>
        <?php foreach ($records as $r): ?>
        <div class="card">
            <div class="card-icon orange"><i class="fas fa-file-medical-alt"></i></div>
            <div class="card-body">
                <h4>سجل طبي — <?= htmlspecialchars($r['doctor_name'] ?? 'طبيب') ?></h4>
                <?php if ($r['test_results']): ?>
                <p><strong>نتايج التحاليل:</strong> <?= nl2br(htmlspecialchars($r['test_results'])) ?></p>
                <?php endif; ?>
                <?php if ($r['imaging_radiology']): ?>
                <p style="margin-top:6px"><strong>الأشعة:</strong> <?= nl2br(htmlspecialchars($r['imaging_radiology'])) ?></p>
                <?php endif; ?>
                <p style="margin-top:6px;color:#94a3b8;font-size:12px"><i class="fas fa-clock"></i> <?= $r['record_date'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <div class="empty">
            <i class="fas fa-folder-open"></i>
            <p>مفيش سجلات طبية لحد دلوقتي</p>
        </div>
        <?php endif; ?>
    </div>

</div>

<script>
function showTab(name) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    event.target.classList.add('active');
}
</script>
</body>
</html>