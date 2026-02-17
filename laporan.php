<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan Pasien</title>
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

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 10px;
        text-align: left;
    }

    th {
        background-color: #1e3c72;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    a.back-link {
        text-decoration: none;
        color: #1e3c72;
        margin-bottom: 15px;
        display: inline-block;
    }

    a.back-link:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>🏥 POLIKLINIK</h3>
        <a href="index.php" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a>
        <a href="pasien.php"><i class="fas fa-user-injured"></i> <span>Data Pasien</span></a>
        <a href="dokter.php"><i class="fas fa-user-md"></i> <span>Data Dokter</span></a>
        <a href="obat.php"><i class="fas fa-pills"></i> <span>Data Obat</span></a>
        <a href="rekammedis.php"><i class="fas fa-notes-medical"></i> <span>Rekam Medis</span></a>
        <a href="kunjungan.php"><i class="fas fa-calendar-check"></i> <span>Kunjungan</span></a>
        <a href="laporan.php"><i class="fas fa-file-alt"></i> <span>Laporan</span></a>
        <a href="poliklinik.php"><i class="fas fa-file-alt"></i> Poliklinik</a>
        <a href="tindakan.php"><i class="fas fa-file-alt"></i> Tindakan</a>
        <a href="laboratorium.php"><i class="fas fa-file-alt"></i> Laboratorium</a>
        <a href="logout.php" style="color: #ffb3b3;"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h4>Laporan Kunjungan Pasien</h4>
            <span>👋 Halo, <b><?= $_SESSION['user']; ?></b></span>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal Kunjungan</th>
                    <th>Nama Pasien</th>
                    <th>Poliklinik</th>
                    <th>Jam</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $q = mysqli_query($conn, "
                        SELECT k.tgl_kunjungan, p.nm_pasien, pl.nm_poli, k.jam_kunjungan
                        FROM Kunjungan k
                        JOIN Pasien p ON k.no_pasien=p.no_pasien
                        JOIN Poliklinik pl ON k.kd_poli=pl.kd_poli
                        ORDER BY k.tgl_kunjungan DESC, k.jam_kunjungan ASC
                    ");
                    while($row=mysqli_fetch_assoc($q)){
                        echo "<tr>
                            <td>{$row['tgl_kunjungan']}</td>
                            <td>{$row['nm_pasien']}</td>
                            <td>{$row['nm_poli']}</td>
                            <td>{$row['jam_kunjungan']}</td>
                        </tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>

</body>

</html>