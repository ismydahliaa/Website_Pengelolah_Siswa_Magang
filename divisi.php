<?php 
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Proses Tambah Data
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_divisi'];
    $query = mysqli_query($conn, "INSERT INTO divisi (nama_divisi) VALUES ('$nama')");
    if ($query) {
        header("Location: divisi.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal menambah divisi!');</script>";
    }
}

$result = mysqli_query($conn, "SELECT * FROM divisi");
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
    <h2>Data Divisi</h2>

    <!-- Tombol untuk buka modal -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Divisi</button>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Divisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_divisi" class="form-label">Nama Divisi</label>
                        <input type="text" class="form-control" id="nama_divisi" name="nama_divisi" required>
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
    <table class="table table-bordered" id="tabelData">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Divisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nama_divisi'] ?></td>
                    <td>
                        <a href="edit_divisi.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus_divisi.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">Hapus</a>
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
    $(document).ready(function() {
        $('#tabelData').DataTable();

        // Tampilkan alert jika sukses
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('sukses')) {
            alert("berhasil!");
            // Hapus parameter ?sukses=1 dari URL tanpa reload
            history.replaceState(null, "", window.location.pathname);
        }
    });
</script>

</body>
</html>
