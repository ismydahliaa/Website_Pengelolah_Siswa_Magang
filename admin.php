<?php
session_start();
include 'function.php';

// Cek login dan role jika role buka superadmin maka jangan izinkan, lalu arahkan kembali ke halaman login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

// Proses tambah user
// ketika tambah user di klik
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    // lakukan hash password agar aman
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $role = 'admin'; // Default role

    // lakukan validasi, jika username atau password kosong maka berikan eror
    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi!";
    } else {

        // lakukan pengecekan apakah username sudah ada di tabel apa belum
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $query = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed', '$role')");
            if ($query) {
                $success = "Akun admin berhasil dibuat!";
            } else {
                $error = "Gagal membuat akun!";
            }
        }
    }
}

// Proses edit user
if (isset($_POST['simpan_edit'])) {
    $id = $_POST['edit_id'];
    $username = $_POST['edit_username'];
    $password = $_POST['edit_password'];

    $cekRole = mysqli_query($conn, "SELECT role FROM users WHERE id = $id");
    $user = mysqli_fetch_assoc($cekRole);

    if ($user['role'] === 'superadmin') {
        $error = "Akun superadmin tidak bisa diedit!";
    } else {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $query = mysqli_query($conn, "UPDATE users SET username='$username', password='$hashed' WHERE id=$id");
        } else {
            $query = mysqli_query($conn, "UPDATE users SET username='$username' WHERE id=$id");
        }

        if ($query) {
            $success = "Data akun berhasil diperbarui.";
        } else {
            $error = "Gagal memperbarui akun.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body style="display: flex;">

<?php include('sidebar.php'); ?>

<div class="main-content p-4 w-100">
    <h2>Manajemen Akun</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"> <?= $error ?> </div>
    <?php elseif ($success): ?>
        <div class="alert alert-success"> <?= $success ?> </div>
    <?php endif; ?>

    <!-- Tombol Tambah Admin -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalRegister">+ Tambah Admin</button>

    <table id="userTable" class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $users = mysqli_query($conn, "SELECT * FROM users");
            while ($row = mysqli_fetch_assoc($users)) :
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                    <?php if ($row['role'] !== 'superadmin') : ?>
                        <button 
                            class="btn btn-warning btn-sm edit-btn"
                            data-id="<?= $row['id'] ?>"
                            data-username="<?= htmlspecialchars($row['username']) ?>"
                        >Edit</button>
                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus akun ini?')">Hapus</a>
                    <?php else : ?>
                        <span class="text-muted">Tidak tersedia</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalRegister" tabindex="-1" aria-labelledby="modalRegisterLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Register Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="register" class="btn btn-primary">Register</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-labelledby="modalEditUserLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="edit_id" id="edit_id">
      <div class="modal-header">
        <h5 class="modal-title">Edit Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="edit_username" id="edit_username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password Baru (kosongkan jika tidak diganti)</label>
            <input type="password" name="edit_password" id="edit_password" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="simpan_edit" class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#userTable').DataTable();

    $('.edit-btn').on('click', function () {
        const id = $(this).data('id');
        const username = $(this).data('username');

        $('#edit_id').val(id);
        $('#edit_username').val(username);
        $('#edit_password').val('');

        const editModal = new bootstrap.Modal(document.getElementById('modalEditUser'));
        editModal.show();
    });
});
</script>
</body>
</html>
