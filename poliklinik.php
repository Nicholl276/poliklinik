<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// ================= TAMBAH =================
if (isset($_POST['tambah'])) {
    $kd_poli = mysqli_real_escape_string($conn, $_POST['kd_poli']);
    $nm_poli = mysqli_real_escape_string($conn, $_POST['nm_poli']);
    $lantai  = mysqli_real_escape_string($conn, $_POST['lantai']);

    // Cek duplikat
    $cek = mysqli_query($conn, "SELECT * FROM poliklinik WHERE kd_poli='$kd_poli'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Kode Poliklinik sudah terdaftar!');window.history.back();</script>";
        exit;
    }

    $insert = mysqli_query($conn, "INSERT INTO poliklinik (kd_poli, nm_poli, lantai) VALUES ('$kd_poli', '$nm_poli', '$lantai')");
    if (!$insert) die("Gagal menambah data: " . mysqli_error($conn));

    header("Location: poliklinik.php");
    exit;
}

// ================= UPDATE =================
if (isset($_POST['update'])) {
    $kd_poli_old = mysqli_real_escape_string($conn, $_POST['kd_poli_old']);
    $kd_poli = mysqli_real_escape_string($conn, $_POST['kd_poli']);
    $nm_poli = mysqli_real_escape_string($conn, $_POST['nm_poli']);
    $lantai  = mysqli_real_escape_string($conn, $_POST['lantai']);

    // Update data
    $update = mysqli_query($conn, "UPDATE poliklinik SET kd_poli='$kd_poli', nm_poli='$nm_poli', lantai='$lantai' WHERE kd_poli='$kd_poli_old'");
    if (!$update) die("Gagal update data: " . mysqli_error($conn));

    header("Location: poliklinik.php");
    exit;
}

// ================= HAPUS =================
if (isset($_GET['hapus'])) {
    $hapus = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM poliklinik WHERE kd_poli='$hapus'") or die(mysqli_error($conn));
    header("Location: poliklinik.php");
    exit;
}

// ================= EDIT =================
$editData = null;
if (isset($_GET['edit'])) {
    $edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $q = mysqli_query($conn, "SELECT * FROM poliklinik WHERE kd_poli='$edit'");
    $editData = mysqli_fetch_assoc($q);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Poliklinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/3b7a3c93e2.js" crossorigin="anonymous"></script>
    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f4f7fb;
        margin: 0;
    }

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
    }

    .sidebar a {
        display: block;
        padding: 14px 22px;
        margin: 6px 14px;
        color: #cfd8e3;
        text-decoration: none;
        font-size: 15px;
        border-radius: 10px;
        transition: 0.3s;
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

    .content {
        margin-left: 250px;
        padding: 30px;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .table-responsive {
        margin-top: 15px;
    }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>🏥 POLIKLINIK</h3>
        <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="pasien.php"><i class="fas fa-user-injured"></i> Data Pasien</a>
        <a href="dokter.php"><i class="fas fa-user-md"></i> Data Dokter</a>
        <a href="obat.php"><i class="fas fa-pills"></i> Data Obat</a>
        <a href="rekammedis.php"><i class="fas fa-notes-medical"></i> Rekam Medis</a>
        <a href="kunjungan.php"><i class="fas fa-calendar-check"></i> Kunjungan</a>
        <a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a>
        <a href="poliklinik.php" class="active"><i class="fas fa-hospital"></i> Poliklinik</a>
        <a href="tindakan.php"><i class="fas fa-stethoscope"></i> Tindakan</a>
        <a href="laboratorium.php"><i class="fas fa-vials"></i> Laboratorium</a>
        <a href="logout.php" style="color: #ffb3b3;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h2>🏥 Data Poliklinik</h2>

        <!-- Form -->
        <div class="card p-4 mb-4">
            <h4 class="mb-3"><?= $editData ? 'Edit Data Poliklinik' : 'Tambah Poliklinik Baru' ?></h4>
            <form method="POST">
                <?php if ($editData): ?>
                <input type="hidden" name="kd_poli_old" value="<?= $editData['kd_poli'] ?>">
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label>Kode Poliklinik</label>
                        <input type="text" name="kd_poli" class="form-control" value="<?= $editData['kd_poli'] ?? '' ?>"
                            <?= $editData ? 'readonly' : '' ?> required>
                    </div>
                    <div class="col-md-4">
                        <label>Nama Poliklinik</label>
                        <input type="text" name="nm_poli" class="form-control" value="<?= $editData['nm_poli'] ?? '' ?>"
                            required>
                    </div>
                    <div class="col-md-4">
                        <label>Lantai</label>
                        <input type="text" name="lantai" class="form-control" value="<?= $editData['lantai'] ?? '' ?>">
                    </div>
                </div>
                <div class="mt-3">
                    <?php if ($editData): ?>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="poliklinik.php" class="btn btn-secondary">Batal</a>
                    <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tabel -->
        <div class="card p-3">
            <h4 class="mb-3">📋 Daftar Poliklinik</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Kode Poli</th>
                            <th>Nama Poliklinik</th>
                            <th>Lantai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM poliklinik ORDER BY kd_poli ASC");
                        if (mysqli_num_rows($q) == 0) {
                            echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada data poliklinik</td></tr>";
                        } else {
                            while ($r = mysqli_fetch_assoc($q)) {
                                echo "<tr>
                                    <td>{$r['kd_poli']}</td>
                                    <td>{$r['nm_poli']}</td>
                                    <td>{$r['lantai']}</td>
                                    <td class='text-center'>
                                        <a href='?edit={$r['kd_poli']}' class='btn btn-sm btn-warning'>Edit</a>
                                        <a href='?hapus={$r['kd_poli']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Hapus data ini?')\">Hapus</a>
                                    </td>
                                </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>