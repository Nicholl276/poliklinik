<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// Tambah Data
if (isset($_POST['tambah'])) {
    $kd_dokter     = mysqli_real_escape_string($conn, $_POST['kd_dokter']);
    $kd_poli       = mysqli_real_escape_string($conn, $_POST['kd_poli']);
    $tgl_kunjungan = mysqli_real_escape_string($conn, $_POST['tgl_kunjungan']);
    $nm_dokter     = mysqli_real_escape_string($conn, $_POST['nm_dokter']);
    $sip           = mysqli_real_escape_string($conn, $_POST['SIP']);
    $tempat_lhr    = mysqli_real_escape_string($conn, $_POST['tempat_lhr']);
    $no_tlp        = mysqli_real_escape_string($conn, $_POST['no_tlp']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "INSERT INTO Dokter 
        (kd_dokter, kd_poli, tgl_kunjungan, nm_dokter, SIP, tempat_lhr, no_tlp, alamat) 
        VALUES('$kd_dokter','$kd_poli','$tgl_kunjungan','$nm_dokter','$sip','$tempat_lhr','$no_tlp','$alamat')");
    header("Location: dokter.php");
    exit;
}

// Update Data
if (isset($_POST['update'])) {
    $kd_dokter     = mysqli_real_escape_string($conn, $_POST['kd_dokter']);
    $kd_poli       = mysqli_real_escape_string($conn, $_POST['kd_poli']);
    $tgl_kunjungan = mysqli_real_escape_string($conn, $_POST['tgl_kunjungan']);
    $nm_dokter     = mysqli_real_escape_string($conn, $_POST['nm_dokter']);
    $sip           = mysqli_real_escape_string($conn, $_POST['SIP']);
    $tempat_lhr    = mysqli_real_escape_string($conn, $_POST['tempat_lhr']);
    $no_tlp        = mysqli_real_escape_string($conn, $_POST['no_tlp']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "UPDATE Dokter 
        SET kd_poli='$kd_poli', tgl_kunjungan='$tgl_kunjungan', nm_dokter='$nm_dokter', 
            SIP='$sip', tempat_lhr='$tempat_lhr', no_tlp='$no_tlp', alamat='$alamat'
        WHERE kd_dokter='$kd_dokter'");
    header("Location: dokter.php");
    exit;
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM Dokter WHERE kd_dokter='$id'");
    header("Location: dokter.php");
    exit;
}

// Edit Data
$editData = null;
if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $q  = mysqli_query($conn, "SELECT * FROM Dokter WHERE kd_dokter='$id'");
    $editData = mysqli_fetch_assoc($q);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Dokter - Sistem Poliklinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/3b7a3c93e2.js" crossorigin="anonymous"></script>
    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f4f7fb;
        margin: 0;
    }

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

    /* Main */
    .main-content {
        margin-left: 240px;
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
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>🏥 POLIKLINIK</h3>
        <a href="index.php" class="active"> Dashboard</a>
        <a href="pasien.php"> Data Pasien</a>
        <a href="dokter.php"> Data Dokter</a>
        <a href="obat.php"> Data Obat</a>
        <a href="rekammedis.php"> Rekam Medis</a>
        <a href="kunjungan.php"> Kunjungan</a>
        <a href="laporan.php"> Laporan</a>
        <a href="poliklinik.php"> Poliklinik</a>
        <a href="tindakan.php"> Tindakan</a>
        <a href="laboratorium.php"> Laboratorium</a>
        <a href="logout.php" style="color: #ffb3b3;"> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h4>Manajemen Data Dokter</h4>
            <span>👋 Halo, <b><?php echo $_SESSION['user']; ?></b></span>
        </div>

        <!-- Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <?php echo $editData ? "Edit Data Dokter" : "Tambah Data Dokter"; ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="text" name="kd_dokter" class="form-control mb-2" placeholder="Kode Dokter"
                        value="<?php echo $editData['kd_dokter'] ?? ''; ?>" <?php echo $editData ? 'readonly' : ''; ?>
                        required>
                    <input type="text" name="kd_poli" class="form-control mb-2" placeholder="Kode Poli"
                        value="<?php echo $editData['kd_poli'] ?? ''; ?>" required>
                    <input type="date" name="tgl_kunjungan" class="form-control mb-2"
                        value="<?php echo $editData['tgl_kunjungan'] ?? ''; ?>" required>
                    <input type="text" name="nm_dokter" class="form-control mb-2" placeholder="Nama Dokter"
                        value="<?php echo $editData['nm_dokter'] ?? ''; ?>" required>
                    <input type="text" name="SIP" class="form-control mb-2" placeholder="SIP"
                        value="<?php echo $editData['SIP'] ?? ''; ?>">
                    <input type="text" name="tempat_lhr" class="form-control mb-2" placeholder="Tempat Lahir"
                        value="<?php echo $editData['tempat_lhr'] ?? ''; ?>">
                    <input type="text" name="no_tlp" class="form-control mb-2" placeholder="No Telepon"
                        value="<?php echo $editData['no_tlp'] ?? ''; ?>">
                    <textarea name="alamat" class="form-control mb-2"
                        placeholder="Alamat"><?php echo $editData['alamat'] ?? ''; ?></textarea>

                    <?php if ($editData): ?>
                    <button type="submit" name="update" class="btn btn-warning"><i class="fa-solid fa-pen"></i>
                        Update</button>
                    <a href="dokter.php" class="btn btn-secondary">Batal</a>
                    <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-primary"><i class="fa-solid fa-plus"></i>
                        Tambah</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">Daftar Dokter</div>
            <div class="card-body">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>Kode Dokter</th>
                            <th>Kode Poli</th>
                            <th>Tgl Kunjungan</th>
                            <th>Nama</th>
                            <th>SIP</th>
                            <th>Tempat Lahir</th>
                            <th>No Tlp</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM Dokter ORDER BY nm_dokter ASC");
                        while($row = mysqli_fetch_assoc($q)) {
                            echo "<tr>
                                <td>{$row['kd_dokter']}</td>
                                <td>{$row['kd_poli']}</td>
                                <td>{$row['tgl_kunjungan']}</td>
                                <td>{$row['nm_dokter']}</td>
                                <td>{$row['SIP']}</td>
                                <td>{$row['tempat_lhr']}</td>
                                <td>{$row['no_tlp']}</td>
                                <td>{$row['alamat']}</td>
                                <td class='text-center'>
                                    <a href='?edit={$row['kd_dokter']}' class='btn btn-sm btn-warning'><i class='fa-solid fa-pen'></i></a>
                                    <a href='?hapus={$row['kd_dokter']}' class='btn btn-sm btn-danger'
                                       onclick=\"return confirm('Yakin hapus data dokter ini?');\"><i class='fa-solid fa-trash'></i></a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>

</html>