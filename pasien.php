<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// ========== TAMBAH DATA ==========
if (isset($_POST['tambah'])) {
    $no      = $_POST['no_pasien'];
    $nama    = $_POST['nm_pasien'];
    $jkel    = $_POST['j_kel'];
    $agama   = $_POST['agama'];
    $alamat  = $_POST['alamat'];
    $tgl_lhr = $_POST['tgl_lhr'];
    $usia    = $_POST['usia'];
    $no_tlp  = $_POST['no_tlp'];
    $nm_kk   = $_POST['nm_kk'];
    $hub_kel = $_POST['hub_kel'];

    mysqli_query($conn, "INSERT INTO Pasien(no_pasien, nm_pasien, j_kel, agama, alamat, tgl_lhr, usia, no_tlp, nm_kk, hub_kel) 
        VALUES('$no','$nama','$jkel','$agama','$alamat','$tgl_lhr','$usia','$no_tlp','$nm_kk','$hub_kel')");
    header("Location: pasien.php");
    exit;
}

// ========== UPDATE DATA ==========
if (isset($_POST['update'])) {
    $no      = $_POST['no_pasien'];
    $nama    = $_POST['nm_pasien'];
    $jkel    = $_POST['j_kel'];
    $agama   = $_POST['agama'];
    $alamat  = $_POST['alamat'];
    $tgl_lhr = $_POST['tgl_lhr'];
    $usia    = $_POST['usia'];
    $no_tlp  = $_POST['no_tlp'];
    $nm_kk   = $_POST['nm_kk'];
    $hub_kel = $_POST['hub_kel'];

    mysqli_query($conn, "UPDATE Pasien SET
        nm_pasien='$nama',
        j_kel='$jkel',
        agama='$agama',
        alamat='$alamat',
        tgl_lhr='$tgl_lhr',
        usia='$usia',
        no_tlp='$no_tlp',
        nm_kk='$nm_kk',
        hub_kel='$hub_kel'
        WHERE no_pasien='$no'");
    header("Location: pasien.php");
    exit;
}

// ========== HAPUS DATA ==========
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM Pasien WHERE no_pasien='$id'");
    header("Location: pasien.php");
    exit;
}

// ========== AMBIL DATA UNTUK EDIT ==========
$editData = null;
if (isset($_GET['edit'])) {
    $id  = $_GET['edit'];
    $q   = mysqli_query($conn, "SELECT * FROM Pasien WHERE no_pasien='$id'");
    $editData = mysqli_fetch_assoc($q);
}
?>

<!DOCTYPE html>
<html lang="en">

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

    /* Content */
    .content {
        margin-left: 250px;
        padding: 30px;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    table {
        background: white;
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
        <div class="container-fluid">
            <h2 class="mb-4">👤 Data Pasien</h2>

            <!-- Formulir Pasien -->
            <div class="card p-4 mb-4">
                <h4 class="mb-3">📝 Formulir Pasien</h4>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>No Pasien</label>
                            <input type="text" name="no_pasien" class="form-control"
                                value="<?= $editData['no_pasien'] ?? '' ?>" <?= $editData ? 'readonly' : '' ?> required>
                        </div>
                        <div class="col-md-6">
                            <label>Nama Pasien</label>
                            <input type="text" name="nm_pasien" class="form-control"
                                value="<?= $editData['nm_pasien'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Jenis Kelamin</label>
                            <select name="j_kel" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" <?= ($editData['j_kel'] ?? '')=='L'?'selected':'' ?>>Laki-laki
                                </option>
                                <option value="P" <?= ($editData['j_kel'] ?? '')=='P'?'selected':'' ?>>Perempuan
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Agama</label>
                            <input type="text" name="agama" class="form-control" value="<?= $editData['agama'] ?? '' ?>"
                                required>
                        </div>
                        <div class="col-md-12">
                            <label>Alamat</label>
                            <input type="text" name="alamat" class="form-control"
                                value="<?= $editData['alamat'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tgl_lhr" class="form-control"
                                value="<?= $editData['tgl_lhr'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Usia</label>
                            <input type="number" name="usia" class="form-control" value="<?= $editData['usia'] ?? '' ?>"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label>No Telepon</label>
                            <input type="text" name="no_tlp" class="form-control"
                                value="<?= $editData['no_tlp'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nama KK</label>
                            <input type="text" name="nm_kk" class="form-control" value="<?= $editData['nm_kk'] ?? '' ?>"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label>Hubungan Keluarga</label>
                            <input type="text" name="hub_kel" class="form-control"
                                value="<?= $editData['hub_kel'] ?? '' ?>" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?php if ($editData): ?>
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <?php else: ?>
                        <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Tabel Data Pasien -->
            <div class="card p-3">
                <h4 class="mb-3">📋 Daftar Pasien</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>No Pasien</th>
                                <th>Nama</th>
                                <th>JK</th>
                                <th>Agama</th>
                                <th>Alamat</th>
                                <th>Tgl Lahir</th>
                                <th>Usia</th>
                                <th>No Telp</th>
                                <th>Nama KK</th>
                                <th>Hubungan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                    $q = mysqli_query($conn, "SELECT * FROM Pasien");
                    while($row = mysqli_fetch_assoc($q)) {
                        echo "<tr>
                            <td>{$row['no_pasien']}</td>
                            <td>{$row['nm_pasien']}</td>
                            <td>{$row['j_kel']}</td>
                            <td>{$row['agama']}</td>
                            <td>{$row['alamat']}</td>
                            <td>{$row['tgl_lhr']}</td>
                            <td>{$row['usia']}</td>
                            <td>{$row['no_tlp']}</td>
                            <td>{$row['nm_kk']}</td>
                            <td>{$row['hub_kel']}</td>
                            <td>
                                <a href='?edit={$row['no_pasien']}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='?hapus={$row['no_pasien']}' onclick=\"return confirm('Yakin hapus?');\" class='btn btn-sm btn-danger'>Hapus</a>
                            </td>
                        </tr>";
                    }
                    ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</body>

</html>