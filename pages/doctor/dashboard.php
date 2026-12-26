<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../../API/db.php";

$user_name = htmlspecialchars($_SESSION['user_name']);

// Get doctor info by name match
$stmt = mysqli_prepare($conn, "SELECT * FROM doctors WHERE full_name = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $_SESSION['user_name']);
mysqli_stmt_execute($stmt);
$doctor = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$doctor_id = $doctor['doctor_id'] ?? null;

// Get appointments for this doctor
$appointments = [];
if ($doctor_id) {
    $stmt = mysqli_prepare($conn,
        "SELECT a.*, p.age, p.gender, p.chronic_diseases FROM appointments a
         LEFT JOIN patients p ON a.patient_id = p.patient_id
         WHERE a.doctor_id = ? ORDER BY a.appointment_date DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $doctor_id);
    mysqli_stmt_execute($stmt);
    $appointments = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Get diagnoses written by this doctor
$diagnoses = [];
if ($doctor_id) {
    $stmt = mysqli_prepare($conn,
        "SELECT dg.*, pa.patient_id,
                u.full_name as patient_name
         FROM diagnosis dg
         LEFT JOIN patients pa ON dg.patient_id = pa.patient_id
         LEFT JOIN users u ON pa.user_id = u.user_id
         WHERE dg.doctor_id = ? ORDER BY dg.diagnosis_date DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $doctor_id);
    mysqli_stmt_execute($stmt);
    $diagnoses = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

$upcoming = array_filter($appointments, fn($a) => $a['appointment_date'] >= date('Y-m-d'));
$today    = array_filter($appointments, fn($a) => $a['appointment_date'] === date('Y-m-d'));

// Handle new diagnosis submission
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_diagnosis') {
    $pid   = intval($_POST['patient_id']);
    $diag  = trim($_POST['diagnosis_result']);
    $meds  = trim($_POST['prescribed_medications']);
    $syms  = trim($_POST['symptoms_list']);
    $tests = trim($_POST['required_tests']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO diagnosis (patient_id, doctor_id, diagnosis_result, prescribed_medications, symptoms_list, required_tests, diagnosis_date)
         VALUES (?, ?, ?, ?, ?, ?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, "iissss", $pid, $doctor_id, $diag, $meds, $syms, $tests);
    if (mysqli_stmt_execute($stmt)) {
        $msg = 'success';
    } else {
        $msg = 'error';
    }
    header("Location: dashboard.php?msg=$msg");
    exit;
}

// Handle medical record submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_record') {
    $pid    = intval($_POST['patient_id']);
    $did    = intval($_POST['diagnosis_id'] ?? 0) ?: null;
    $tests  = trim($_POST['test_results']);
    $imgng  = trim($_POST['imaging_radiology']);
    $anal   = trim($_POST['analysis']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO medical_records (patient_id, doctor_id, diagnosis_id, test_results, imaging_radiology, analysis, record_date)
         VALUES (?, ?, ?, ?, ?, ?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, "iiisss", $pid, $doctor_id, $did, $tests, $imgng, $anal);
    if (mysqli_stmt_execute($stmt)) {
        $msg = 'success';
    } else {
        $msg = 'error';
    }
    header("Location: dashboard.php?msg=$msg");
    exit;
}

// Get all patients (for diagnosis form)
$patients_list = mysqli_fetch_all(
    mysqli_query($conn, "SELECT p.patient_id, u.full_name FROM patients p JOIN users u ON p.user_id = u.user_id ORDER BY u.full_name"),
    MYSQLI_ASSOC
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" href="img/logo.jpg" type="image/jpeg" />
    <title>Doctor Dashboard - SalvaMedic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4ff; color: #1e293b; }

        .header {
            background: linear-gradient(90deg, #0f4c75, #1b6ca8);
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

        .container { max-width: 1100px; margin: 0 auto; padding: 28px 20px; }

        /* Doctor info card */
        .doctor-info {
            background: linear-gradient(135deg, #0f4c75, #1b6ca8);
            border-radius: 16px; padding: 24px 28px; margin-bottom: 24px;
            color: white; display: flex; align-items: center; gap: 20px;
        }
        .doctor-avatar {
            width: 64px; height: 64px; background: rgba(255,255,255,0.2);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 26px; flex-shrink: 0;
        }
        .doctor-info h2 { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .doctor-info p  { font-size: 13px; opacity: 0.85; }
        .doctor-info .badge {
            background: rgba(255,255,255,0.2);
            padding: 4px 12px; border-radius: 20px;
            font-size: 12px; display: inline-block; margin-top: 6px;
        }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: white; border-radius: 14px;
            padding: 20px; text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-card .icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin: 0 auto 10px;
        }
        .stat-card h3 { font-size: 28px; font-weight: 700; color: #0f4c75; }
        .stat-card p  { font-size: 12px; color: #64748b; margin-top: 2px; }
        .icon.blue   { background: #e0f0ff; color: #1b6ca8; }
        .icon.green  { background: #e8fdf0; color: #16a34a; }
        .icon.amber  { background: #fff7ed; color: #ea580c; }

        /* Tabs */
        .tabs { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
        .tab {
            padding: 9px 20px; border-radius: 10px; border: none;
            font-size: 13px; font-weight: 600; cursor: pointer;
            font-family: inherit; transition: 0.2s;
            background: white; color: #64748b;
        }
        .tab.active { background: #0f4c75; color: white; }
        .tab:hover:not(.active) { background: #e0f0ff; color: #0f4c75; }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Appointment card */
        .card {
            background: white; border-radius: 14px;
            padding: 18px 22px; margin-bottom: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex; align-items: flex-start; gap: 14px;
        }
        .card-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .card-icon.blue  { background: #e0f0ff; color: #1b6ca8; }
        .card-icon.green { background: #e8fdf0; color: #16a34a; }
        .card-body { flex: 1; }
        .card-body h4 { font-size: 15px; font-weight: 700; margin-bottom: 5px; }
        .card-body p  { font-size: 13px; color: #64748b; line-height: 1.7; }
        .badge-sm {
            display: inline-block; padding: 2px 9px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge-today    { background: #fef9c3; color: #854d0e; }
        .badge-upcoming { background: #e0f0ff; color: #1b6ca8; }
        .badge-past     { background: #f1f5f9; color: #64748b; }

        /* Forms */
        .form-card {
            background: white; border-radius: 16px;
            padding: 28px; margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .form-card h3 {
            font-size: 17px; font-weight: 700; color: #0f4c75;
            margin-bottom: 20px; padding-bottom: 10px;
            border-bottom: 2px solid #e0f0ff;
        }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { font-size: 13px; font-weight: 600; color: #374151; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            padding: 10px 14px; font-size: 14px;
            font-family: inherit; outline: none; transition: 0.2s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus { border-color: #1b6ca8; }
        .form-group textarea { resize: vertical; min-height: 90px; }
        .submit-btn {
            background: linear-gradient(135deg, #0f4c75, #1b6ca8);
            color: white; border: none; border-radius: 10px;
            padding: 12px 28px; font-size: 14px; font-weight: 600;
            cursor: pointer; font-family: inherit; margin-top: 16px;
            transition: opacity 0.2s;
        }
        .submit-btn:hover { opacity: 0.88; }

        .success-alert {
            background: #e8fdf0; border: 1.5px solid #86efac;
            border-radius: 10px; padding: 12px 16px;
            color: #166534; font-size: 13px; margin-bottom: 16px;
        }
        .empty {
            text-align: center; padding: 50px 20px;
            color: #94a3b8; font-size: 14px;
        }
        .empty i { font-size: 40px; margin-bottom: 12px; display: block; }

        @media (max-width: 640px) {
            .stats { grid-template-columns: 1fr 1fr; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="header">
    <h1><i class="fas fa-user-md" style="margin-left:8px"></i> SalvaMedic — Doctor</h1>
    <div class="header-right">
        <span style="font-size:13px">د. <?= $user_name ?></span>
        <a href="../../index.php"><i class="fas fa-home"></i> الرئيسية</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </div>
</div>

<div class="container">

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
    <div class="success-alert"><i class="fas fa-check-circle"></i> تم الحفظ بنجاح ✅</div>
    <?php endif; ?>

    <!-- Doctor Info -->
    <div class="doctor-info">
        <div class="doctor-avatar"><i class="fas fa-user-md"></i></div>
        <div>
            <h2>د. <?= $user_name ?></h2>
            <?php if ($doctor): ?>
            <p><?= htmlspecialchars($doctor['specialty']) ?> — <?= htmlspecialchars($doctor['clinic_address'] ?? '') ?></p>
            <span class="badge"><i class="fas fa-star"></i> تقييم <?= $doctor['rating'] ?>/10 &nbsp;|&nbsp; خبرة <?= $doctor['experience_years'] ?> سنة</span>
            <?php else: ?>
            <p>طبيب متخصص</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="icon blue"><i class="fas fa-calendar-check"></i></div>
            <h3><?= count($upcoming) ?></h3>
            <p>مواعيد قادمة</p>
        </div>
        <div class="stat-card">
            <div class="icon amber"><i class="fas fa-calendar-day"></i></div>
            <h3><?= count($today) ?></h3>
            <p>مواعيد اليوم</p>
        </div>
        <div class="stat-card">
            <div class="icon green"><i class="fas fa-diagnoses"></i></div>
            <h3><?= count($diagnoses) ?></h3>
            <p>تشخيصات كتبتها</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab active" onclick="showTab('appointments')">
            <i class="fas fa-calendar"></i> المواعيد
        </button>
        <button class="tab" onclick="showTab('diagnosis')">
            <i class="fas fa-diagnoses"></i> كتابة تشخيص
        </button>
        <button class="tab" onclick="showTab('records')">
            <i class="fas fa-file-medical"></i> إضافة سجل طبي
        </button>
        <button class="tab" onclick="showTab('history')">
            <i class="fas fa-history"></i> تشخيصاتي السابقة
        </button>
    </div>

    <!-- Appointments Tab -->
    <div id="tab-appointments" class="tab-panel active">
        <?php if (count($today) > 0): ?>
        <p style="font-size:13px;font-weight:700;color:#0f4c75;margin-bottom:10px;">مواعيد اليوم</p>
        <?php foreach ($today as $a): ?>
        <div class="card">
            <div class="card-icon blue"><i class="fas fa-user-injured"></i></div>
            <div class="card-body">
                <h4><?= htmlspecialchars($a['patient_name']) ?> <span class="badge-sm badge-today">اليوم</span></h4>
                <p>
                    <i class="fas fa-phone" style="margin-left:4px"></i> <?= htmlspecialchars($a['phone']) ?> &nbsp;|&nbsp;
                    <?php if ($a['age']): ?><i class="fas fa-birthday-cake" style="margin-left:4px"></i> <?= $a['age'] ?> سنة &nbsp;|&nbsp;<?php endif; ?>
                    <?php if ($a['chronic_diseases']): ?><i class="fas fa-heartbeat" style="margin-left:4px"></i> <?= htmlspecialchars($a['chronic_diseases']) ?><?php endif; ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>

        <?php if (count($upcoming) > 0): ?>
        <p style="font-size:13px;font-weight:700;color:#64748b;margin:16px 0 10px;">مواعيد قادمة</p>
        <?php foreach ($upcoming as $a): ?>
        <?php if ($a['appointment_date'] !== date('Y-m-d')): ?>
        <div class="card">
            <div class="card-icon" style="background:#e0f0ff;color:#1b6ca8"><i class="fas fa-calendar-alt"></i></div>
            <div class="card-body">
                <h4><?= htmlspecialchars($a['patient_name']) ?> <span class="badge-sm badge-upcoming"><?= $a['appointment_date'] ?></span></h4>
                <p>
                    <i class="fas fa-phone" style="margin-left:4px"></i> <?= htmlspecialchars($a['phone']) ?>
                    <?php if ($a['age']): ?> &nbsp;|&nbsp; <?= $a['age'] ?> سنة<?php endif; ?>
                </p>
            </div>
        </div>
        <?php endif; endforeach; ?>
        <?php endif; ?>

        <?php if (count($appointments) === 0): ?>
        <div class="empty">
            <i class="fas fa-calendar-times"></i>
            <p>مفيش مواعيد لحد دلوقتي</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Diagnosis Form Tab -->
    <div id="tab-diagnosis" class="tab-panel">
        <div class="form-card">
            <h3><i class="fas fa-diagnoses" style="margin-left:8px"></i> كتابة تشخيص جديد</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_diagnosis">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>اختر المريض</label>
                        <select name="patient_id" required>
                            <option value="">-- اختر المريض --</option>
                            <?php foreach ($patients_list as $p): ?>
                            <option value="<?= $p['patient_id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>الأعراض</label>
                        <textarea name="symptoms_list" placeholder="اكتب الأعراض..."></textarea>
                    </div>
                    <div class="form-group full">
                        <label>التشخيص</label>
                        <textarea name="diagnosis_result" placeholder="اكتب التشخيص..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>الأدوية الموصوفة</label>
                        <textarea name="prescribed_medications" placeholder="الأدوية..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>التحاليل المطلوبة</label>
                        <textarea name="required_tests" placeholder="التحاليل..."></textarea>
                    </div>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> حفظ التشخيص
                </button>
            </form>
        </div>
    </div>

    <!-- Medical Record Form Tab -->
    <div id="tab-records" class="tab-panel">
        <div class="form-card">
            <h3><i class="fas fa-file-medical-alt" style="margin-left:8px"></i> إضافة سجل طبي</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_record">
                <div class="form-grid">
                    <div class="form-group">
                        <label>اختر المريض</label>
                        <select name="patient_id" required>
                            <option value="">-- اختر المريض --</option>
                            <?php foreach ($patients_list as $p): ?>
                            <option value="<?= $p['patient_id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>رقم التشخيص (اختياري)</label>
                        <input type="number" name="diagnosis_id" placeholder="ID التشخيص المرتبط">
                    </div>
                    <div class="form-group full">
                        <label>نتايج التحاليل</label>
                        <textarea name="test_results" placeholder="نتايج التحاليل..."></textarea>
                    </div>
                    <div class="form-group full">
                        <label>الأشعة والتصوير</label>
                        <textarea name="imaging_radiology" placeholder="نتايج الأشعة..."></textarea>
                    </div>
                    <div class="form-group full">
                        <label>تحليل الحالة</label>
                        <textarea name="analysis" placeholder="تحليل الحالة الكلي..."></textarea>
                    </div>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> حفظ السجل
                </button>
            </form>
        </div>
    </div>

    <!-- History Tab -->
    <div id="tab-history" class="tab-panel">
        <?php if (count($diagnoses) > 0): ?>
        <?php foreach ($diagnoses as $d): ?>
        <div class="card">
            <div class="card-icon green"><i class="fas fa-diagnoses"></i></div>
            <div class="card-body">
                <h4><?= htmlspecialchars($d['patient_name'] ?? 'مريض') ?></h4>
                <p><strong>التشخيص:</strong> <?= nl2br(htmlspecialchars($d['diagnosis_result'])) ?></p>
                <?php if ($d['prescribed_medications']): ?>
                <p style="margin-top:4px"><strong>الأدوية:</strong> <?= htmlspecialchars($d['prescribed_medications']) ?></p>
                <?php endif; ?>
                <p style="margin-top:6px;color:#94a3b8;font-size:12px"><i class="fas fa-clock"></i> <?= $d['diagnosis_date'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <div class="empty">
            <i class="fas fa-notes-medical"></i>
            <p>مكتبتش أي تشخيص لحد دلوقتي</p>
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