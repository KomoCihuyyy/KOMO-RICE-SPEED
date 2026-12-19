<?php
require_once 'fungsi.php';
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') pindah('admin/index.php');
    pindah('pelanggan/index.php');
}
$error = '';
if (isset($_POST['clogin'])) {
    $user = trim($_POST['tuser'] ?? '');
    $pass = $_POST['tpass'] ?? '';
    $data = $db->get('users', ['username'=>$user]);
    if ($data && password_verify($pass, $data['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        if ($data['role'] === 'pelanggan') {
            $pel = $db->get('pelanggan', ['user_id'=>$data['id']]);
            $_SESSION['pelanggan_id'] = $pel['id'] ?? 0;
            pindah('pelanggan/index.php');
        }
        pindah('admin/index.php');
    } else $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | KOMO RICE SPEED</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="asset/css/style.css" rel="stylesheet"></head>
<body class="login-page"><div class="login-card"><a class="brand mb-3 d-block text-center" href="index.php">🌾 KOMO RICE SPEED</a><h3 class="text-center">Selamat Datang</h3><p class="text-center text-muted">Masuk untuk melanjutkan</p>
<?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?><?php tampilPesan(); ?>
<form method="post"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="tuser" required autofocus></div><div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="tpass" required></div><button class="btn btn-green w-100" name="clogin" value="1">Login</button></form>
<p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar pelanggan</a></p><small class="text-muted d-block text-center mt-3">Admin awal: admin / admin123</small></div></body></html>
