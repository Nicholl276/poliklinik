<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Poliklinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/3b7a3c93e2.js" crossorigin="anonymous"></script>
    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f4f7fb;
        margin: 0;
    }

    /* Sidebar */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 240px;
        background: linear-gradient(180deg, #1e3c72, #2a5298);
        color: white;
        padding-top: 25px;
        box-shadow: 3px 0 15px rgba(0, 0, 0, 0.1);
    }

    .sidebar h3 {
        text-align: center;
        font-weight: bold;
        margin-bottom: 40px;
        font-size: 22px;
        letter-spacing: 1px;
    }

    .sidebar a {
        display: block;
        padding: 14px 22px;
        margin: 6px 14px;
        color: #cfd8e3;
        text-decoration: none;
        font-size: 15px;
        border-radius: 10px;
        transition: all 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .sidebar a i {
        margin-right: 12px;
        font-size: 16px;
    }

    /* Main content */
    .main-content {
        margin-left: 250px;
        padding: 25px;
    }

    .topbar {
        background: white;
        padding: 18px 25px;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .topbar h4 {
        margin: 0;
        font-weight: 700;
        color: #1e3c72;
    }

    .topbar span {
        font-size: 15px;
        color: #444;
    }

    .welcome-card {
        background: white;
        padding: 35px;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        text-align: center;
        margin-bottom: 35px;
    }

    .welcome-card h2 {
        font-weight: 700;
        color: #1e3c72;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 25px;
    }

    .menu-card {
        background: white;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
    }

    .menu-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        font-size: 28px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
    }

    .menu-card h5 {
        font-size: 17px;
        font-weight: 600;
        color: #333;
        margin-top: 10px;
    }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>🏥 POLIKLINIK</h3>
        <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
        <a href="pasien.php"><i class="fas fa-user-injured"></i> Data Pasien</a>
        <a href="dokter.php"><i class="fas fa-user-md"></i> Data Dokter</a>
        <a href="obat.php"><i class="fas fa-pills"></i> Data Obat</a>
        <a href="rekammedis.php"><i class="fas fa-notes-medical"></i> Rekam Medis</a>
        <a href="kunjungan.php"><i class="fas fa-calendar-check"></i> Kunjungan</a>
        <a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a>
        <a href="poliklinik.php"><i class="fas fa-file-alt"></i> Poliklinik</a>
        <a href="tindakan.php"><i class="fas fa-file-alt"></i> Tindakan</a>
        <a href="laboratorium.php"><i class="fas fa-file-alt"></i> Laboratorium</a>
        <a href="logout.php" style="color: #ffb3b3;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h4>Sistem Informasi Poliklinik</h4>
            <span>👋 Halo, <b><?= $_SESSION['user']; ?></b></span>
        </div>

        <div class="welcome-card">
            <h2>Selamat datang di Dashboard</h2>
            <p>Silakan pilih menu di bawah untuk mengelola data poliklinik</p>
        </div>

       <div class="menu-grid">
    <a href="pasien.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">🧑‍⚕️</div>
            <h5>Data Pasien</h5>
        </div>
    </a>

    <a href="dokter.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">👨‍⚕️</div>
            <h5>Data Dokter</h5>
        </div>
    </a>

    <a href="obat.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">💊</div>
            <h5>Data Obat</h5>
        </div>
    </a>

    <a href="rekammedis.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">📄</div>
            <h5>Rekam Medis</h5>
        </div>
    </a>

    <a href="kunjungan.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">📅</div>
            <h5>Kunjungan</h5>
        </div>
    </a>

    <a href="laporan.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">📊</div>
            <h5>Laporan</h5>
        </div>
    </a>

    <a href="poliklinik.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">🏥</div>
            <h5>Poliklinik</h5>
        </div>
    </a>

    <a href="tindakan.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">✍️</div>
            <h5>Tindakan</h5>
        </div>
    </a>

    <a href="laboratorium.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">🧪</div>
            <h5>Laboratorium</h5>
        </div>
    </a>

    <a href="logout.php" class="text-decoration-none">
        <div class="menu-card">
            <div class="menu-icon">🚪</div>
            <h5>Logout</h5>
        </div>
    </a>
</div>

        </div>
    </div>

</body>

</html>