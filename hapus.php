<?php
include 'function.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
// ambil id yang dikirim
$id = $_GET['id'];

// query untuk hapus
$hapus = mysqli_query($conn, "DELETE FROM siswa_magang WHERE id = $id");

// jika hapus berhasil maka arahkan kembali ke halaman siswa dan sukses
if ($hapus) {
    header("Location: index.php?sukses=1");
    exit;
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location.href = 'index.php';</script>";
}
?>
