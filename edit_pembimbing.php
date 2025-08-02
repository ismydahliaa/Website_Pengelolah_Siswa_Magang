<?php
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// Ambil data pembimbing berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM pembimbing WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Ambil semua divisi
$divisi = mysqli_query($conn, "SELECT * FROM divisi");

// Proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $divisi_id = $_POST['divisi_id'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    $update = mysqli_query($conn, "UPDATE pembimbing 
                                   SET nama = '$nama', divisi_id = $divisi_id, email = '$email', no_hp = '$no_hp' 
                                   WHERE id = $id");
    if ($update) {
        header("Location: pembimbing.php?sukses=1");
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
    <title>Edit Pembimbing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Pembimbing</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Divisi</label>
            <select name="divisi_id" class="form-select" required>
                <option value="">-- Pilih Divisi --</option>
                <?php while ($d = mysqli_fetch_assoc($divisi)) : ?>
                    <option value="<?= $d['id'] ?>" <?= $data['divisi_id'] == $d['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['nama_divisi']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp']) ?>">
        </div>
        <button type="submit" name="update" class="btn btn-success">Simpan Perubahan</button>
        <a href="pembimbing.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
