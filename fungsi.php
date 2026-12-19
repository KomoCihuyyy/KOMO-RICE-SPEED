<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';
$db = new Database();

function e($teks) { return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8'); }
function rupiah($angka) { return 'Rp ' . number_format((float)$angka, 0, ',', '.'); }
function pindah($url) { header("Location: $url"); exit; }
function pesan($jenis, $isi) { $_SESSION['flash'] = ['jenis'=>$jenis, 'isi'=>$isi]; }
function tampilPesan() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert alert-'.e($f['jenis']).' alert-dismissible fade show">'.e($f['isi']).'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['flash']);
    }
}
function wajibLogin() { if (!isset($_SESSION['login'])) pindah('../index.php'); }
function wajibAdmin() { wajibLogin(); if (($_SESSION['role'] ?? '') !== 'admin') pindah('../pelanggan/index.php'); }
function wajibPelanggan() { wajibLogin(); if (($_SESSION['role'] ?? '') !== 'pelanggan') pindah('../admin/index.php'); }
