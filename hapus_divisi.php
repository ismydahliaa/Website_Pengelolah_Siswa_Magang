<?php
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "DELETE FROM divisi WHERE id = $id");

if ($query) {
    header("Location: divisi.php?sukses=1");
    exit;
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location.href = 'divisi.php';</script>";
}
?>
