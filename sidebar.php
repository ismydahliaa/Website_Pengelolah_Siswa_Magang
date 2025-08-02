<?php
if (!isset($_SESSION)) session_start();
?>

<!-- Tambahkan Font Awesome di head HTML utama -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>

<!-- Layout Container -->
<div class="layout">
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="sidebar-title">Panel Admin</h4>
    <a href="index.php"><i class="fas fa-user-graduate"></i> Data Siswa</a>
    <a href="sekolah.php"><i class="fas fa-school"></i> Data Sekolah</a>
    <a href="divisi.php"><i class="fas fa-sitemap"></i> Data Divisi</a>
    <a href="pembimbing.php"><i class="fas fa-chalkboard-teacher"></i> Data Pembimbing</a>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'superadmin') : ?>
      <a href="admin.php"><i class="fas fa-user-plus"></i> Register Admin</a>
    <?php endif; ?>

    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Konten Utama -->
  <div class="main-content">
    <!-- Konten dinamis di sini (misalnya include halaman lain) -->
  </div>
</div>

<!-- CSS -->
<style>
  html, body {
    margin: 0;
    padding: 0;
    height: 100%;
  }

  .layout {
    display: flex;
    height: 100vh;
    overflow: hidden;
  }

  .sidebar {
    width: 250px;
    background: linear-gradient(135deg, #4b6cb7, #182848);
    padding: 20px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
  }

  .sidebar-title {
    color: #fff;
    font-size: 1.8rem;
    margin-bottom: 30px;
    font-weight: 700;
    text-align: center;
  }

  .sidebar a {
    display: flex;
    align-items: center;
    color: #d0d7ff;
    text-decoration: none;
    font-size: 1.1rem;
    padding: 12px 15px;
    margin-bottom: 10px;
    border-radius: 8px;
    transition: background 0.3s ease, color 0.3s ease;
  }

  .sidebar a i {
    margin-right: 12px;
    font-size: 1.3rem;
  }

  .sidebar a:hover {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    font-weight: 600;
  }

  .sidebar a.active {
    background: #f39c12;
    color: #fff;
    font-weight: 700;
  }

  .main-content {
    flex-grow: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f7f9fc;
  }
</style>
