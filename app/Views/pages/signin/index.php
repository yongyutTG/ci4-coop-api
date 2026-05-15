<?php
// session_start();

// สุ่มตัวเลข CAPTCHA ถ้ายังไม่ได้สร้าง
if (!isset($_SESSION['captcha'])) {
    $_SESSION['captcha'] = rand(1000, 9999);
}

// จำค่าผู้ใช้
$remembered_user = $_COOKIE['remember_username'] ?? '';

$users = [
    "admin" => "123456",
];

$error = "";

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background: linear-gradient(to right,rgb(220, 218, 224),rgb(65, 48, 92));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 15px;
        }
        .btn-primary {
            background-color: #3d216b;
            border: none;
        }
        .btn-primary:hover {
            background-color: #3d216b;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <h4 class="text-center mb-4 "><i class="bi bi-person-circle"></i> เข้าสู่ระบบ</h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger text-center"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('home') ?>" method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">ชื่อผู้ใช้</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($remembered_user) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">รหัสผ่าน</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>

                        <!-- <div class="mb-3">
                            <label class="form-label">กรอกเลข CAPTCHA</label>
                            <div class="input-group">
                                <span class="input-group-text bg-warning fw-bold"><?= $_SESSION['captcha'] ?></span>
                                <input type="text" name="captcha" class="form-control" placeholder="กรอกเลขด้านซ้าย" required>
                            </div>
                        </div> -->

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" <?= $remembered_user ? 'checked' : '' ?>>
                            <label class="form-check-label" for="remember">จำฉันไว้</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> เข้าสู่ระบบ
                        </button>

                        <div class="text-center mt-3">
                            <a href="forgot-password.php" class="text-decoration-none text-danger">ลืมรหัสผ่าน?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
