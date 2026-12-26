<?php
include "../../API/db.php";

$result  = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_id");
$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}

$images = ['img1.jpg','img2.jpg','img3.jpeg','img4.jpeg','img5.jpeg','img6.jpeg','img130.jpg','img140.jpg'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" href="img/logo.jpg" type="image/jpeg" />
    <title>Our Doctors - SalvaMedic</title>
    <link rel="stylesheet" href="doctor.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card { cursor: pointer; transition: transform 0.3s, box-shadow 0.3s; position: relative; overflow: hidden; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 16px 40px rgba(0,0,0,0.15); }
        .book-overlay {
            position: absolute; bottom: 0; left: 0; right: 0;
            background: linear-gradient(transparent, rgba(37,99,235,0.92));
            color: white; text-align: center;
            padding: 28px 12px 16px; opacity: 0; transition: opacity 0.3s;
            font-weight: 600; font-size: 0.95rem;
        }
        .card:hover .book-overlay { opacity: 1; }
        .card h4 { color: #2563eb; font-weight: 500; font-size: 0.85rem; margin: 2px 0 6px; }
        .card .meta { font-size: 0.78rem; color: #888; margin-bottom: 8px; }
        .social-links { position: relative; z-index: 2; }
    </style>
</head>
<body>

<section class="page-header">
    <div class="container"></div>
    <h1>Our Doctors</h1>
    <nav class="breadcrumb-nav">
        <a href="../../index.php"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <span>Doctors</span>
    </nav>
    <div>
        <div class="sayed"><img src="../../img/img22.png" alt=""></div>
        <div class="hhmad"><img src="../../img/img22.png" alt=""></div>
        <div class="ah6666"><img src="../../img/img33.png" style="position:relative;right:15rem;" alt=""></div>
    </div>
    <img src="../../img/img110.png" alt="">
</section>

<div class="container">

<?php if (empty($doctors)): ?>
    <p style="text-align:center;padding:40px;color:#666;">No doctors found.</p>
<?php else: ?>
    <?php foreach ($doctors as $i => $doctor):
        $img      = $images[$i % count($images)];
        $id       = $doctor['doctor_id'];
        $name     = htmlspecialchars($doctor['full_name']);
        $spec     = htmlspecialchars($doctor['specialty']);
        $exp      = $doctor['experience_years'] ? $doctor['experience_years'] . ' yrs exp' : '';
        $fee      = $doctor['consultation_fee']  ? 'EGP ' . $doctor['consultation_fee'] : '';
        $book_url = "../../pages/booking/book_appointment.php"
                  . "?doctor_id=" . urlencode($id)
                  . "&doctor="    . urlencode($name)
                  . "&dept="      . urlencode($spec);
    ?>
    <div class="card" onclick="window.location.href='<?= $book_url ?>'">
        <img src="../../img/<?= $img ?>" alt="<?= $name ?>">
        <h3><?= $name ?></h3>
        <h4><?= $spec ?></h4>
        <p class="meta">
            <?php if ($exp): ?><i class="fas fa-briefcase-medical"></i> <?= $exp ?><?php endif; ?>
            <?php if ($exp && $fee): ?> &nbsp;|&nbsp; <?php endif; ?>
            <?php if ($fee): ?><i class="fas fa-tag"></i> <?= $fee ?><?php endif; ?>
        </p>
        <div class="social-links" onclick="event.stopPropagation()">
            <a href="#" class="social-icon twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-icon linkedin"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
        </div>
        <div class="book-overlay"><i class="fas fa-calendar-check"></i> Book Appointment</div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

</div>

<script>
function bookDoctor(id, name, dept) {
    window.location.href = '../../pages/booking/book_appointment.php'
        + '?doctor_id=' + encodeURIComponent(id)
        + '&doctor='    + encodeURIComponent(name)
        + '&dept='      + encodeURIComponent(dept);
}
</script>
</body>
</html>