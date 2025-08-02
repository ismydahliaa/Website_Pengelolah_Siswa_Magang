<?php
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Proses Tambah Sekolah
if (isset($_POST['tambah'])) {
    $nama_sekolah = $_POST['nama_sekolah'];
    $query = mysqli_query($conn, "INSERT INTO sekolah (nama_sekolah) VALUES ('$nama_sekolah')");
    if ($query) {
        header("Location: sekolah.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan sekolah!');</script>";
    }
}

// Ambil data sekolah
$result = mysqli_query($conn, "SELECT * FROM sekolah");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Divisi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <style>
        body { display: flex; }
        .sidebar { width: 250px; height: 100vh; background-color: #343a40; }
        .sidebar a { color: white; padding: 15px; display: block; text-decoration: none; }
        .sidebar a:hover { background-color: #495057; }
        .main-content { flex-grow: 1; padding: 20px; }
    </style>
</head>
<body>

<?php require 'sidebar.php'; ?>


<div class="main-content">
    <h2>Data Sekolah</h2>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Sekolah</button>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sekolah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
                        <input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <table class="table table-bordered" id="tabelSekolah">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sekolah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_sekolah']) ?></td>
                <td>
                    <a href="edit_sekolah.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_sekolah.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus sekolah ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#tabelSekolah').DataTable();

        // Alert sukses
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('sukses')) {
            alert("berhasil!");
            history.replaceState(null, "", window.location.pathname);
        }
    });
</script>

</body>
</html>
