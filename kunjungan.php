<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include "koneksi.php";

// Tambah
if (isset($_POST['tambah'])) {
    $tgl = $_POST['tgl_kunjungan'];
    $no_pasien = $_POST['no_pasien'];
    $kd_poli = $_POST['kd_poli'];
    $jam = $_POST['jam_kunjungan'];

    $sql = "INSERT INTO Kunjungan(tgl_kunjungan,no_pasien,kd_poli,jam_kunjungan)
            VALUES('$tgl','$no_pasien','$kd_poli','$jam')";
    if(mysqli_query($conn,$sql)){
        header("Location: kunjungan.php"); exit;
    } else { echo "Error: " . mysqli_error($conn); }
}

// Update
if (isset($_POST['update'])) {
    $tgl = $_POST['tgl_kunjungan'];
    $no_pasien = $_POST['no_pasien'];
    $kd_poli = $_POST['kd_poli'];
    $jam = $_POST['jam_kunjungan'];

    $sql = "UPDATE Kunjungan SET kd_poli='$kd_poli', jam_kunjungan='$jam' 
            WHERE tgl_kunjungan='$tgl' AND no_pasien='$no_pasien'";
    mysqli_query($conn,$sql);
    header("Location: kunjungan.php"); exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id=$_GET['hapus'];
    $tgl=$_GET['tgl'];
    mysqli_query($conn,"DELETE FROM Kunjungan WHERE no_pasien='$id' AND tgl_kunjungan='$tgl'");
    header("Location: kunjungan.php"); exit;
}

// Edit
$editData=null;
if (isset($_GET['edit'])) {
    $id=$_GET['edit']; $tgl=$_GET['tgl'];
    $q=mysqli_query($conn,"SELECT * FROM Kunjungan WHERE no_pasien='$id' AND tgl_kunjungan='$tgl'");
    $editData=mysqli_fetch_assoc($q);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kunjungan Pasien</title>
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
        <a href="tindakan.php"> Tindakan</a>
        <a href="laboratorium.php"> Laboratorium</a>
        <a href="logout.php" style="color: #ffb3b3;"> Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2>📅 Kunjungan Pasien</h2>

        <div class="card p-4 mb-4">
            <h4 class="mb-3">📝 Form Kunjungan</h4>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tgl_kunjungan" class="form-control"
                            value="<?= $editData['tgl_kunjungan'] ?? '' ?>" <?= $editData?'readonly':'' ?> required>
                    </div>
                    <div class="col-md-3">
                        <label>No Pasien</label>
                        <select name="no_pasien" class="form-select" <?= $editData?'readonly':'' ?> required>
                            <?php
                        $pasien = mysqli_query($conn,"SELECT no_pasien, nm_pasien FROM Pasien");
                        while($p=mysqli_fetch_assoc($pasien)){
                            $sel = ($editData && $editData['no_pasien']==$p['no_pasien'])?"selected":"";
                            echo "<option value='{$p['no_pasien']}' $sel>{$p['no_pasien']} - {$p['nm_pasien']}</option>";
                        }
                        ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Kode Poli</label>
                        <select name="kd_poli" class="form-select" required>
                            <?php
                        $polis = mysqli_query($conn,"SELECT kd_poli, nm_poli FROM Poliklinik");
                        while($pl=mysqli_fetch_assoc($polis)){
                            $sel = ($editData && $editData['kd_poli']==$pl['kd_poli'])?"selected":"";
                            echo "<option value='{$pl['kd_poli']}' $sel>{$pl['kd_poli']} - {$pl['nm_poli']}</option>";
                        }
                        ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Jam</label>
                        <input type="time" name="jam_kunjungan" class="form-control"
                            value="<?= $editData['jam_kunjungan'] ?? '' ?>" required>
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
            <h4 class="mb-3">📋 Daftar Kunjungan</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Tanggal</th>
                            <th>No Pasien</th>
                            <th>Nama Pasien</th>
                            <th>Kode Poli</th>
                            <th>Nama Poli</th>
                            <th>Jam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
            $q=mysqli_query($conn,"SELECT k.*, p.nm_pasien, pl.nm_poli 
                                    FROM Kunjungan k 
                                    JOIN Pasien p ON k.no_pasien=p.no_pasien
                                    JOIN Poliklinik pl ON k.kd_poli=pl.kd_poli");
            while($r=mysqli_fetch_assoc($q)){
                echo "<tr>
                    <td>{$r['tgl_kunjungan']}</td>
                    <td>{$r['no_pasien']}</td>
                    <td>{$r['nm_pasien']}</td>
                    <td>{$r['kd_poli']}</td>
                    <td>{$r['nm_poli']}</td>
                    <td>{$r['jam_kunjungan']}</td>
                    <td>
                        <a href='?edit={$r['no_pasien']}&tgl={$r['tgl_kunjungan']}' class='btn btn-sm btn-warning'>Edit</a> 
                        <a href='?hapus={$r['no_pasien']}&tgl={$r['tgl_kunjungan']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Hapus?')\">Hapus</a>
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