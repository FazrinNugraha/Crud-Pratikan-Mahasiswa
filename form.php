<?php
session_start();
if (!isset($_SESSION['login'])) header("Location: login.php");

include 'koneksi.php';

$op = $_GET['op'] ?? '';
$id = $_GET['id'] ?? '';
$nim = $nama = $alamat = $fakultas = $kehadiran = $LP = $LA = "";
$error = "";

if ($op == 'edit' && $id) {
    $q = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
    $nim = $data['nim'];
    $nama = $data['nama'];
    $alamat = $data['alamat'];
    $fakultas = $data['fakultas'];
    $kehadiran = $data['Kehadiran'];
    $LP = $data['LP'];
    $LA = $data['LA'];
}

if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $fakultas = $_POST['fakultas'];
    $kehadiran = $_POST['kehadiran'];
    $LP = $_POST['lp'];
    $LA = $_POST['la'];

    if ($nim && $nama && $alamat && $fakultas && $kehadiran !== "" && $LP !== "" && $LA !== "") {
        if ($op == 'edit') {
            $q = mysqli_query($koneksi, "UPDATE mahasiswa SET nim='$nim', nama='$nama', alamat='$alamat', fakultas='$fakultas', kehadiran='$kehadiran', lp='$LP', la='$LA' WHERE id='$id'");
        } else {
            $q = mysqli_query($koneksi, "INSERT INTO mahasiswa (nim, nama, alamat, fakultas, kehadiran, LP, LA ) VALUES ('$nim','$nama','$alamat','$fakultas','$kehadiran','$LP','$LP')");
        }

        if ($q) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data mahasiswa";
        }
    } else {
        $error = "Lengkapi semua data mahasiswa";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Praktikan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
     <style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #5e8ac7ff); 
        /* gradasi lembut biru abu */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .table th {
        background: #007bff;
        color: white;
        text-align: center;
    }

    .table td {
        vertical-align: middle;
    }
</style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0"><?= $op == 'edit' ? 'Edit' : 'Tambah' ?> Data Praktikan</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" name="nim" id="nim" class="form-control" value="<?= $nim ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control" value="<?= $nama ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" name="alamat" id="alamat" class="form-control" value="<?= $alamat ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="fakultas" class="form-label">Fakultas</label>
                            <select name="fakultas" id="fakultas" class="form-select" required>
                                <option value="">Pilih Fakultas</option>
                                <option value="Teknologi Industri" <?= $fakultas == 'Teknologi Industri' ? 'selected' : '' ?>>Teknologi Industri</option>
                                <option value="Ekonomi" <?= $fakultas == 'Ekonomi' ? 'selected' : '' ?>>Ekonomi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="kehadiran" class="form-label">Kehadiran</label>
                            <select name="kehadiran" id="kehadiran" class="form-select" required>
                                <option value="">Pilih Kehadiran</option>
                                <option value="hadir" <?= $kehadiran == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                                <option value="tidak hadir" <?= $kehadiran == 'tidak hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="lp" class="form-label">Nilai LP</label>
                            <input type="number" name="lp" id="lp" class="form-control" value="<?= $LP ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="la" class="form-label">Nilai LA</label>
                            <input type="number" name="la" id="la" class="form-control" value="<?= $LA ?>" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" name="simpan"><?= $op == 'edit' ? 'Update' : 'Simpan' ?></button>
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
