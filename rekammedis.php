<?php
session_start();
if (!isset($_SESSION['user'])) { 
    header("Location: login.php"); 
    exit; 
}
include "koneksi.php";

// ================= TAMBAH =================
if (isset($_POST['tambah'])) {
    // Escape input
    $no_RM           = mysqli_real_escape_string($conn, $_POST['no_RM']);
    $kd_tindakan     = mysqli_real_escape_string($conn, $_POST['kd_tindakan']);
    $kd_obat         = mysqli_real_escape_string($conn, $_POST['kd_obat']);
    $no_pasien       = mysqli_real_escape_string($conn, $_POST['no_pasien']);
    $diagnosa        = mysqli_real_escape_string($conn, $_POST['diagnosa']);
    $resep           = mysqli_real_escape_string($conn, $_POST['resep']);
    $keluhan         = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $tgl_pemeriksaan = mysqli_real_escape_string($conn, $_POST['tgl_pemeriksaan']);
    $ket             = mysqli_real_escape_string($conn, $_POST['ket']);

    // Cek foreign key
    $cekObat     = mysqli_query($conn, "SELECT 1 FROM obat WHERE kd_obat='$kd_obat'");
    $cekTindakan = mysqli_query($conn, "SELECT 1 FROM tindakan WHERE kd_tindakan='$kd_tindakan'");
    $cekPasien   = mysqli_query($conn, "SELECT 1 FROM pasien WHERE no_pasien='$no_pasien'");

    if(mysqli_num_rows($cekObat)==0 || mysqli_num_rows($cekTindakan)==0 || mysqli_num_rows($cekPasien)==0){
        echo "<script>alert('Kode Obat/Tindakan atau No Pasien tidak valid!');window.history.back();</script>";
        exit;
    }

    // Ambil kd_user dari session
    $username = $_SESSION['user'];
    $qUser = mysqli_query($conn, "SELECT kd_user FROM login WHERE username='$username'");
    $dUser = mysqli_fetch_assoc($qUser);
    $kd_user = $dUser['kd_user'];

    // Insert
    $insert = mysqli_query($conn,"INSERT INTO rekam_medis
    (no_RM,kd_tindakan,kd_obat,no_pasien,diagnosa,resep,keluhan,tgl_pemeriksaan,ket,kd_user) 
    VALUES(
        '$no_RM','$kd_tindakan','$kd_obat','$no_pasien','$diagnosa','$resep','$keluhan','$tgl_pemeriksaan','$ket','$kd_user'
    )");

    if(!$insert){
        die("Gagal tambah rekam medis: " . mysqli_error($conn));
    }

    header("Location: rekammedis.php"); 
    exit;
}

// ================= UPDATE =================
if (isset($_POST['update'])) {
    $no_RM           = mysqli_real_escape_string($conn, $_POST['no_RM']);
    $kd_tindakan     = mysqli_real_escape_string($conn, $_POST['kd_tindakan']);
    $kd_obat         = mysqli_real_escape_string($conn, $_POST['kd_obat']);
    $no_pasien       = mysqli_real_escape_string($conn, $_POST['no_pasien']);
    $diagnosa        = mysqli_real_escape_string($conn, $_POST['diagnosa']);
    $resep           = mysqli_real_escape_string($conn, $_POST['resep']);
    $keluhan         = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $tgl_pemeriksaan = mysqli_real_escape_string($conn, $_POST['tgl_pemeriksaan']);
    $ket             = mysqli_real_escape_string($conn, $_POST['ket']);

    $update = mysqli_query($conn,"UPDATE rekam_medis
    SET kd_tindakan='$kd_tindakan', kd_obat='$kd_obat', no_pasien='$no_pasien',
    diagnosa='$diagnosa', resep='$resep', keluhan='$keluhan', 
    tgl_pemeriksaan='$tgl_pemeriksaan', ket='$ket'
    WHERE no_RM='$no_RM'");

    if(!$update){
        die("Gagal update rekam medis: " . mysqli_error($conn));
    }

    header("Location: rekammedis.php"); 
    exit;
}

// ================= HAPUS =================
if (isset($_GET['hapus'])) {
    $hapus = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn,"DELETE FROM rekam_medis WHERE no_RM='$hapus'") or die(mysqli_error($conn));
    header("Location: rekammedis.php"); 
    exit;
}

// ================= EDIT =================
$editData=null;
if (isset($_GET['edit'])) {
    $edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $q=mysqli_query($conn,"SELECT * FROM rekam_medis WHERE no_RM='$edit'");
    $editData=mysqli_fetch_assoc($q);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekam Medis</title>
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
    <div class="sidebar">
        <h3>🏥 POLIKLINIK</h3>
        <a href="index.php"> Dashboard</a>
        <a href="pasien.php"> Data Pasien</a>
        <a href="dokter.php"> Data Dokter</a>
        <a href="obat.php"> Data Obat</a>
        <a href="rekammedis.php" class="active"> Rekam Medis</a>
        <a href="kunjungan.php"> Kunjungan</a>
        <a href="laporan.php"> Laporan</a>
        <a href="poliklinik.php"> Poliklinik</a>
        <a href="tindakan.php"> Tindakan</a>
        <a href="laboratorium.php"> Laboratorium</a>
        <a href="logout.php" style="color: #ffb3b3;"> Logout</a>
    </div>

    <div class="content">
        <h2>📝 Rekam Medis</h2>

        <!-- Form -->
        <div class="card p-4 mb-4">
            <h4 class="mb-3">Form Rekam Medis</h4>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label>No RM</label>
                        <input type="text" name="no_RM" class="form-control" value="<?= $editData['no_RM'] ?? '' ?>"
                            <?= $editData?'readonly':'' ?> required>
                    </div>
                    <div class="col-md-3">
                        <label>No Pasien</label>
                        <select name="no_pasien" class="form-control" required>
                            <option value="">-- Pilih Pasien --</option>
                            <?php
                            $qpas = mysqli_query($conn, "SELECT * FROM pasien");
                            while($pas=mysqli_fetch_assoc($qpas)){
                                $sel = ($editData && $editData['no_pasien']==$pas['no_pasien'])?'selected':'';
                                echo "<option value='{$pas['no_pasien']}' $sel>{$pas['no_pasien']} - {$pas['nama_pasien']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Kode Tindakan</label>
                        <select name="kd_tindakan" class="form-control" required>
                            <option value="">-- Pilih Tindakan --</option>
                            <?php
                            $qtind = mysqli_query($conn, "SELECT * FROM tindakan");
                            while($tind=mysqli_fetch_assoc($qtind)){
                                $sel = ($editData && $editData['kd_tindakan']==$tind['kd_tindakan'])?'selected':'';
                                echo "<option value='{$tind['kd_tindakan']}' $sel>{$tind['kd_tindakan']} - {$tind['nama_tindakan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Kode Obat</label>
                        <select name="kd_obat" class="form-control" required>
                            <option value="">-- Pilih Obat --</option>
                            <?php
                            $qob = mysqli_query($conn, "SELECT * FROM obat");
                            while($ob=mysqli_fetch_assoc($qob)){
                                $sel = ($editData && $editData['kd_obat']==$ob['kd_obat'])?'selected':'';
                                echo "<option value='{$ob['kd_obat']}' $sel>{$ob['kd_obat']} - {$ob['nama_obat']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Diagnosa</label>
                        <input type="text" name="diagnosa" class="form-control"
                            value="<?= $editData['diagnosa'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>Resep</label>
                        <input type="text" name="resep" class="form-control" value="<?= $editData['resep'] ?? '' ?>"
                            required>
                    </div>
                    <div class="col-md-4">
                        <label>Keluhan</label>
                        <input type="text" name="keluhan" class="form-control" value="<?= $editData['keluhan'] ?? '' ?>"
                            required>
                    </div>
                    <div class="col-md-3">
                        <label>Tanggal Pemeriksaan</label>
                        <input type="date" name="tgl_pemeriksaan" class="form-control"
                            value="<?= $editData['tgl_pemeriksaan'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label>Keterangan</label>
                        <input type="text" name="ket" class="form-control" value="<?= $editData['ket'] ?? '' ?>">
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

        <!-- Tabel -->
        <div class="card p-3">
            <h4 class="mb-3">📋 Daftar Rekam Medis</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No RM</th>
                            <th>No Pasien</th>
                            <th>Kode Tindakan</th>
                            <th>Kode Obat</th>
                            <th>Diagnosa</th>
                            <th>Resep</th>
                            <th>Keluhan</th>
                            <th>Tgl Periksa</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q=mysqli_query($conn,"SELECT * FROM rekam_medis");
                        while($r=mysqli_fetch_assoc($q)){
                            echo "<tr>
                                <td>{$r['no_RM']}</td>
                                <td>{$r['no_pasien']}</td>
                                <td>{$r['kd_tindakan']}</td>
                                <td>{$r['kd_obat']}</td>
                                <td>{$r['diagnosa']}</td>
                                <td>{$r['resep']}</td>
                                <td>{$r['keluhan']}</td>
                                <td>{$r['tgl_pemeriksaan']}</td>
                                <td>{$r['ket']}</td>
                                <td class='text-center'>
                                    <a href='?edit={$r['no_RM']}' class='btn btn-sm btn-warning'>Edit</a> 
                                    <a href='?hapus={$r['no_RM']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Hapus data ini?')\">Hapus</a>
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