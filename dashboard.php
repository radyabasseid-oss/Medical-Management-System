<?php
session_start();
require_once 'Database.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$db = new Database();
$conn = $db->getConnection();

if (isset($_GET['delete'])) {
    $conn->prepare("DELETE FROM patients WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: dashboard.php");
}

$patients = $conn->query("SELECT * FROM patients ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | IMMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: #2c3e50; padding: 1rem 2rem; }
        .video-container { border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin: 2rem 0; background: #000; }
        .table-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .badge-dept { background: #e3f2fd; color: #1976d2; border: 1px solid #1976d2; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark d-flex justify-content-between">
    <a class="navbar-brand fw-bold" href="#">MEDICAL SYSTEM</a>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Sign Out</a>
</nav>

<div class="container">
    <div class="video-container">
        <video width="100%" height="450" controls>
            <source src="assets/bg_video.mp4" type="video/mp4">
        </video>
    </div>

    <div class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark">Patient Records</h4>
            <a href="add_patient.php" class="btn btn-success btn-sm">+ Add New Patient</a>
        </div>
        
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Patient Name</th>
                    <th>Department</th>
                    <th>Booking Fees</th>
                    <th>Visit Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($patients as $p): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                    <td><span class="badge badge-dept"><?= $p['section'] ?></span></td>
                    <td class="text-success fw-bold">$<?= $p['booking_fees'] ?></td>
                    <td><?= $p['visit_date'] ?> <br><small class="text-muted"><?= $p['visit_day'] ?></small></td>
                    <td>
                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>