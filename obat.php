<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include "koneksi.php";

// Tambah
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO Obat(kd_obat, nm_obat, jml_obat, ukuran, harga) VALUES(
        '{$_POST['kd_obat']}','{$_POST['nm_obat']}','{$_POST['jml_obat']}','{$_POST['ukuran']}','{$_POST['harga']}')");
    header("Location: obat.php"); exit;
}

// Update
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE Obat SET nm_obat='{$_POST['nm_obat']}', jml_obat='{$_POST['jml_obat']}', ukuran='{$_POST['ukuran']}', harga='{$_POST['harga']}' WHERE kd_obat='{$_POST['kd_obat']}'");
    header("Location: obat.php"); exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM Obat WHERE kd_obat='{$_GET['hapus']}'");
    header("Location: obat.php"); exit;
}

// Edit
$editData=null;
if (isset($_GET['edit'])) {
    $q=mysqli_query($conn,"SELECT * FROM Obat WHERE kd_obat='{$_GET['edit']}'");
    $editData=mysqli_fetch_assoc($q);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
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
        <a href="tindakan.php"> Tindakasn</a>
        <a href="laboratorium.php"> Laboratorium</a>
        <a href="logout.php" style="color: #ffb3b3;"> Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2>💊 Data Obat</h2>

        <div class="card p-4 mb-4">
            <h4 class="mb-3">📝 Form Obat</h4>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label>Kode Obat</label>
                        <input type="text" name="kd_obat" class="form-control" value="<?= $editData['kd_obat'] ?? '' ?>"
                            <?= $editData?'readonly':'' ?> required>
                    </div>
                    <div class="col-md-3">
                        <label>Nama Obat</label>
                        <input type="text" name="nm_obat" class="form-control" value="<?= $editData['nm_obat'] ?? '' ?>"
                            required>
                    </div>
                    <div class="col-md-2">
                        <label>Jumlah</label>
                        <input type="number" name="jml_obat" class="form-control"
                            value="<?= $editData['jml_obat'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label>Ukuran</label>
                        <input type="text" name="ukuran" class="form-control" value="<?= $editData['ukuran'] ?? '' ?>"
                            required>
                    </div>
                    <div class="col-md-2">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" value="<?= $editData['harga'] ?? '' ?>"
                            required>
                    </div>
                </div>
                <div class="mt-3">
                    <?php if($editData): ?>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card p-3">
            <h4 class="mb-3">📋 Daftar Obat</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Jumlah</th>
                            <th>Ukuran</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
            $q=mysqli_query($conn,"SELECT * FROM Obat");
            while($r=mysqli_fetch_assoc($q)){
                echo "<tr>
                    <td>{$r['kd_obat']}</td>
                    <td>{$r['nm_obat']}</td>
                    <td>{$r['jml_obat']}</td>
                    <td>{$r['ukuran']}</td>
                    <td>{$r['harga']}</td>
                    <td>
                        <a href='?edit={$r['kd_obat']}' class='btn btn-sm btn-warning'>Edit</a> 
                        <a href='?hapus={$r['kd_obat']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Hapus?')\">Hapus</a>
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