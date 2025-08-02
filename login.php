<?php
session_start();
include 'function.php'; // Pastikan ada koneksi $conn ke database

$error = ""; // untuk menyimpan pesan eror

// jika login dipencet
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // query untuk cari user berdasarkan username
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    // jika ditemukan maka
    if ($row = mysqli_fetch_assoc($result)) {
      // lakuka verifikasi apakah user dengan username tersebut sesuai passwordnya, dan jika sesuai arahkan menjuju index
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = [
                'id' => $row['id'],
                'username' => $row['username'],
                'role' => $row['role']
            ];
            header("Location: index.php");
            exit;
        } 
        // jika password salah maka pesan eror password salah
        else {
            $error = "Password salah!";
        }
    } 
    // jika user dengan username tersebut tidak ditemukan maka pesa eror username tidak ditemukan
    else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Login Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #4b6cb7, #182848);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<div class="card col-md-4">
  <h3 class="text-center mb-4">Login Admin</h3>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label for="username" class="form-label">Username</label>
      <input type="text" class="form-control" name="username" required />
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required />
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>
</div>

</body>
</html>
