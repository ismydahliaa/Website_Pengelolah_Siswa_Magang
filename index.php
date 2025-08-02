<?php 
include 'function.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Proses Tambah Data Siswa Magang
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $sekolah_id = $_POST['sekolah_id'];
    $divisi_id = $_POST['divisi_id'];
    $pembimbing_id = $_POST['pembimbing_id'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];

    $query = mysqli_query($conn, "INSERT INTO siswa_magang 
        (nama, sekolah_id, divisi_id, pembimbing_id, tanggal_mulai, tanggal_selesai)
        VALUES ('$nama', $sekolah_id, $divisi_id, $pembimbing_id, '$tanggal_mulai', '$tanggal_selesai')");

    if ($query) {
        header("Location: index.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal menambah siswa magang!');</script>";
    }
}

// Ambil data siswa magang dengan join tabel terkait
$sql = "SELECT siswa_magang.*, sekolah.nama_sekolah, divisi.nama_divisi, pembimbing.nama AS nama_pembimbing 
        FROM siswa_magang
        JOIN sekolah ON siswa_magang.sekolah_id = sekolah.id
        JOIN divisi ON siswa_magang.divisi_id = divisi.id
        JOIN pembimbing ON siswa_magang.pembimbing_id = pembimbing.id";


$result = mysqli_query($conn, $sql);

// Ambil data dropdown
$sekolah_list = mysqli_query($conn, "SELECT * FROM sekolah");
$divisi_list = mysqli_query($conn, "SELECT * FROM divisi");
$pembimbing_list = mysqli_query($conn, "SELECT * FROM pembimbing");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Data Siswa Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" />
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
    <h2>Data Siswa Magang</h2>

    <!-- Tombol buka modal tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Siswa Magang</button>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Siswa Magang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" id="nama" name="nama" required />
                    </div>

                    <div class="mb-3">
                        <label for="sekolah_id" class="form-label">Sekolah</label>
                        <select class="form-select" id="sekolah_id" name="sekolah_id" required>
                            <option value="">-- Pilih Sekolah --</option>
                            <?php while($sk = mysqli_fetch_assoc($sekolah_list)) : ?>
                                <option value="<?= $sk['id'] ?>"><?= htmlspecialchars($sk['nama_sekolah']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="divisi_id" class="form-label">Divisi</label>
                        <select class="form-select" id="divisi_id" name="divisi_id" required>
                            <option value="">-- Pilih Divisi --</option>
                            <?php while($d = mysqli_fetch_assoc($divisi_list)) : ?>
                                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nama_divisi']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="pembimbing_id" class="form-label">Pembimbing</label>
                        <select class="form-select" id="pembimbing_id" name="pembimbing_id" required>
                            <option value="">-- Pilih Pembimbing --</option>
                            <?php while($p = mysqli_fetch_assoc($pembimbing_list)) : ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required />
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required />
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
                <th>Nama</th>
                <th>Sekolah</th>
                <th>Divisi</th>
                <th>Pembimbing</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Aksi</th>
            </tr>
        </thead>
       <tbody>
    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?= $no++ ?></td> <!-- Nomor urut -->
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['nama_sekolah']) ?></td>
        <td><?= htmlspecialchars($row['nama_divisi']) ?></td>
        <td><?= htmlspecialchars($row['nama_pembimbing']) ?></td>
        <td><?= $row['tanggal_mulai'] ?></td>
        <td><?= $row['tanggal_selesai'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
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
        $('#tabelData').DataTable();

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
