<?php
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM sekolah WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama_sekolah'];
    $update = mysqli_query($conn, "UPDATE sekolah SET nama_sekolah = '$nama' WHERE id = $id");
    if ($update) {
        header("Location: sekolah.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal mengupdate sekolah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Sekolah</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
            <input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah" value="<?= htmlspecialchars($data['nama_sekolah']) ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="sekolah.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
