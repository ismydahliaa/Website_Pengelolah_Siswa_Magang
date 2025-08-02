<?php
include 'function.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "DELETE FROM pembimbing WHERE id = $id");

if ($query) {
    header("Location: pembimbing.php?sukses=1");
    exit;
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location.href = 'pembimbing.php';</script>";
}
?>
