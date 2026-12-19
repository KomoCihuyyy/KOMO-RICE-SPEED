<?php
require_once 'fungsi.php';
$error = '';
if (isset($_POST['cdaftar'])) {
    $nama = trim($_POST['tnama'] ?? '');
    $user = trim($_POST['tuser'] ?? '');
    $pass = $_POST['tpass'] ?? '';
    $telepon = trim($_POST['ttelepon'] ?? '');
    $alamat = trim($_POST['talamat'] ?? '');
    if ($nama === '' || $user === '' || strlen($pass) < 6 || $telepon === '' || $alamat === '') $error = 'Lengkapi semua data. Password minimal 6 karakter.';
    elseif ($db->countWhere('users', ['username'=>$user]) > 0) $error = 'Username sudah digunakan.';
    else {
        $db->insert('users', ['username'=>$user, 'password'=>password_hash($pass, PASSWORD_DEFAULT), 'role'=>'pelanggan']);
        $uid = $db->lastId();
        $db->insert('pelanggan', ['user_id'=>$uid, 'nama'=>$nama, 'telepon'=>$telepon, 'alamat'=>$alamat]);
        pesan('success','Pendaftaran berhasil. Silakan login.');
        pindah('index.php');
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar | KOMO RICE SPEED</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="asset/css/style.css" rel="stylesheet"></head><body class="login-page"><div class="login-card"><a class="brand mb-3 d-block text-center" href="index.php">🌾 KOMO RICE SPEED</a><h3 class="text-center">Daftar Pelanggan</h3><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><form method="post"><div class="mb-2"><label class="form-label">Nama lengkap</label><input class="form-control" name="tnama" required></div><div class="mb-2"><label class="form-label">Username</label><input class="form-control" name="tuser" required></div><div class="mb-2"><label class="form-label">Password (minimal 6 karakter)</label><input class="form-control" type="password" name="tpass" minlength="6" required></div><div class="mb-2"><label class="form-label">Nomor telepon</label><input class="form-control" name="ttelepon" required></div><div class="mb-3"><label class="form-label">Alamat lengkap</label><textarea class="form-control" name="talamat" required></textarea></div><button class="btn btn-green w-100" name="cdaftar" value="1">Daftar</button></form><p class="text-center mt-3"><a href="index.php">Kembali ke login</a></p></div></body></html>
