<?php
session_start();
include 'function.php';

// Cek apakah user login dan punya role superadmin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Cegah hapus superadmin
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE id = $id AND role = 'superadmin'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Akun superadmin tidak bisa dihapus!'); window.location='register.php';</script>";
        exit;
    }

    $hapus = mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    if ($hapus) {
        header("Location: admin.php?hapus=1");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus akun!'); window.location='register.php';</script>";
    }
}
?>
