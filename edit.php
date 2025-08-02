<?php
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// jadi setelah klik edit 

// dia akan mengambil id yang dikirim
$id = $_GET['id'];
// cari data di tabel berdasarkan 
$data = mysqli_query($conn, "SELECT * FROM siswa_magang WHERE id = $id");
$siswa = mysqli_fetch_assoc($data);

// mengambil data yang diperlukan 
$sekolah_list = mysqli_query($conn, "SELECT * FROM sekolah");
$divisi_list = mysqli_query($conn, "SELECT * FROM divisi");
$pembimbing_list = mysqli_query($conn, "SELECT * FROM pembimbing");


// jika tombol submit dipencet 
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $sekolah_id = $_POST['sekolah_id'];
    $divisi_id = $_POST['divisi_id'];
    $pembimbing_id = $_POST['pembimbing_id'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];

// query untuk update data berdasarkan id yang dipanggil
    $update = mysqli_query($conn, "UPDATE siswa_magang SET 
        nama = '$nama',
        sekolah_id = $sekolah_id,
        divisi_id = $divisi_id,
        pembimbing_id = $pembimbing_id,
        tanggal_mulai = '$tanggal_mulai',
        tanggal_selesai = '$tanggal_selesai'
        WHERE id = $id");

    if ($update) {
        header("Location: index.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal mengedit data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Siswa Magang</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($siswa['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Sekolah</label>
            <select name="sekolah_id" class="form-select" required>
                <?php while ($s = mysqli_fetch_assoc($sekolah_list)) : ?>
                    <option value="<?= $s['id'] ?>" <?= $siswa['sekolah_id'] == $s['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nama_sekolah']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Divisi</label>
            <select name="divisi_id" class="form-select" required>
                <?php while ($d = mysqli_fetch_assoc($divisi_list)) : ?>
                    <option value="<?= $d['id'] ?>" <?= $siswa['divisi_id'] == $d['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['nama_divisi']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Pembimbing</label>
            <select name="pembimbing_id" class="form-select" required>
                <?php while ($p = mysqli_fetch_assoc($pembimbing_list)) : ?>
                    <option value="<?= $p['id'] ?>" <?= $siswa['pembimbing_id'] == $p['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="<?= $siswa['tanggal_mulai'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" value="<?= $siswa['tanggal_selesai'] ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>
