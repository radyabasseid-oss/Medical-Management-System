<?php
session_start();
require_once 'Database.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $day = date('l', strtotime($_POST['visit_date']));
    $sql = "INSERT INTO patients (name, age, national_id, section, booking_fees, phone, visit_date, visit_day) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['age'], $_POST['national_id'], $_POST['section'], $_POST['booking_fees'], $_POST['phone'], $_POST['visit_date'], $day]);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="card p-4 shadow-lg mx-auto" style="max-width: 600px; border-radius: 20px;">
        <h3 class="mb-4 fw-bold text-center">Patient Registration</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">National ID</label>
                <input type="text" name="national_id" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Department</label>
                    <select name="section" class="form-select">
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Dental">Dental</option>
                        <option value="Surgery">Surgery</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Booking Fees ($)</label>
                    <input type="number" step="0.01" name="booking_fees" class="form-control" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Visit Date</label>
                <input type="date" name="visit_date" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100 py-2 fw-bold">Save Patient Record</button>
            <div class="text-center mt-3">
                <a href="dashboard.php" class="text-decoration-none text-muted">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>