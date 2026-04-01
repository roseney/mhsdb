<?php
require_once 'db.php';
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tb_users WHERE username = ? AND `password` = MD5(?)");
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();
        if ($user) {
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            header('Location: index.php'); exit;
        } else {
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIMAKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{font-family:'Plus Jakarta Sans',sans-serif;box-sizing:border-box;}
        body{background:linear-gradient(135deg,#1e3a5f 0%,#2d6a9f 60%,#1a5276 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
        .login-wrap{width:100%;max-width:420px;}
        .login-card{background:#fff;border-radius:24px;padding:40px;box-shadow:0 24px 60px rgba(0,0,0,.25);}
        .logo-wrap{width:72px;height:72px;background:linear-gradient(135deg,#1e3a5f,#2d6a9f);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:32px;color:white;box-shadow:0 8px 24px rgba(30,58,95,.35);}
        .login-card h4{font-weight:800;color:#1e3a5f;text-align:center;font-size:22px;margin-bottom:4px;}
        .login-card p{text-align:center;color:#6c757d;font-size:13px;margin-bottom:28px;}
        .form-label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#5a7184;margin-bottom:8px;}
        .form-control{border-radius:12px;border:1.5px solid #dee2e6;padding:12px 14px;font-size:14px;background:#f8fafc;transition:all .2s;}
        .form-control:focus{border-color:#2d6a9f;box-shadow:0 0 0 3px rgba(45,106,159,.12);background:#fff;}
        .btn-login{background:linear-gradient(135deg,#1e3a5f,#2d6a9f);color:white;border:none;border-radius:12px;padding:13px;font-weight:700;font-size:15px;width:100%;transition:opacity .2s;}
        .btn-login:hover{opacity:.9;color:white;}
        .hint{text-align:center;font-size:12px;color:#adb5bd;margin-top:18px;padding-top:16px;border-top:1px solid #f0f0f0;}
        .alert-danger{background:#fdf0ef;color:#c0392b;border:none;border-radius:12px;font-size:14px;}
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="logo-wrap"><i class="bi bi-mortarboard-fill"></i></div>
        <h4>SIMAKA</h4>
        <p>Sistem Informasi Manajemen Data Mahasiswa</p>

        <?php if($error):?>
        <div class="alert alert-danger py-2 px-3 mb-3">
            <i class="bi bi-exclamation-circle me-1"></i><?=htmlspecialchars($error)?>
        </div>
        <?php endif;?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="<?=htmlspecialchars($_POST['username']??'')?>">
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>
        <div class="hint">Default: <strong>admin</strong> / <strong>admin123</strong></div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
