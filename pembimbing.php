<?php
include 'function.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Tambah data pembimbing
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $divisi_id = $_POST['divisi_id'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    $query = mysqli_query($conn, "INSERT INTO pembimbing (nama, divisi_id, email, no_hp)
                                   VALUES ('$nama', $divisi_id, '$email', '$no_hp')");

    if ($query) {
        header("Location: pembimbing.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan pembimbing!');</script>";
    }
}

// Ambil data pembimbing + join divisi
$result = mysqli_query($conn, "
    SELECT pembimbing.*, divisi.nama_divisi
    FROM pembimbing
    JOIN divisi ON pembimbing.divisi_id = divisi.id
");

$divisi_list = mysqli_query($conn, "SELECT * FROM divisi");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembimbing</title>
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
    <h2>Data Pembimbing</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Pembimbing</button>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pembimbing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="divisi_id" class="form-label">Divisi</label>
                        <select class="form-select" name="divisi_id" required>
                            <option value="">-- Pilih Divisi --</option>
                            <?php while($d = mysqli_fetch_assoc($divisi_list)) : ?>
                                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nama_divisi']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No HP</label>
                        <input type="text" class="form-control" name="no_hp">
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
    <table class="table table-bordered tabelpp" id="tabelPembimbing">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Divisi</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['nama_divisi']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['no_hp']) ?></td>
                <td>
                    <a href="edit_pembimbing.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_pembimbing.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#tabelPembimbing').DataTable();
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('sukses')) {
            alert("berhasil!");
            history.replaceState(null, "", window.location.pathname);
        }
    });
</script>

</body>
</html>
