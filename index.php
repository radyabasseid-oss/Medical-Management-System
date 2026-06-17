<?php
session_start();
require_once 'Database.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$_POST['username'], $_POST['password']]);
    if ($stmt->fetch()) {
        $_SESSION['user_id'] = true;
        header("Location: dashboard.php");
        exit();
    } else { $error = "Invalid Username or Password!"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Medical Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* الصورة تملأ الشاشة بالكامل كخلفية */
        .bg-image {
            background-image: url('assets/hero.jpg');
            height: 100%; 
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9); /* شفافية بسيطة */
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(5px); /* تأثير زجاجي */
        }

        .login-card h2 { color: #2c3e50; font-weight: bold; margin-bottom: 30px; }
        .btn-login { background: #007bff; border: none; padding: 12px; font-weight: bold; transition: 0.3s; }
        .btn-login:hover { background: #0056b3; transform: scale(1.02); }
    </style>
</head>
<body>

<div class="bg-image">
    <div class="login-card">
        <h2>IMMS Portal</h2>
        <p class="text-muted mb-4">Integrated Medical Management System</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger py-2 small"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="admin" required>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="123456" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-login">SIGN IN</button>
        </form>
    </div>
</div>

</body>
</html>