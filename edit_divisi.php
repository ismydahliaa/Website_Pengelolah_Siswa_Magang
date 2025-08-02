<?php
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM divisi WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama_divisi'];
    $update = mysqli_query($conn, "UPDATE divisi SET nama_divisi = '$nama' WHERE id = $id");
    if ($update) {
        header("Location: divisi.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal mengupdate data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Divisi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Divisi</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="nama_divisi" class="form-label">Nama Divisi</label>
            <input type="text" class="form-control" id="nama_divisi" name="nama_divisi" value="<?= $data['nama_divisi'] ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="divisi.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
