<?php
session_start();
if (!isset($_SESSION['login']))
    header("Location: login.php");
include 'koneksi.php';

// --- Hapus Data ---
if (isset($_GET['op']) && $_GET['op'] == 'delete') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");
    $_SESSION['pesan'] = "Data berhasil dihapus!";
    header("Location: index.php");
    exit;
}

// --- Filter & Search ---
$where = [];
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $where[] = "(nim LIKE '%$search%' OR nama LIKE '%$search%')"; 
}
if (!empty($_GET['fakultas'])) {
    $fakultas = mysqli_real_escape_string($koneksi, $_GET['fakultas']);
    $where[] = "fakultas = '$fakultas'";
}
if (!empty($_GET['kehadiran'])) {
    $kehadiran = mysqli_real_escape_string($koneksi, $_GET['kehadiran']);
    $where[] = "Kehadiran = '$kehadiran'";
}

$sql = "SELECT * FROM mahasiswa";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$q = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Praktikan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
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

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Praktikan</h3>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>

        <!-- Pesan Sukses -->
        <?php if (!empty($_SESSION['pesan'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['pesan'];
                unset($_SESSION['pesan']); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span>Daftar Mahasiswa Praktikum</span>
                <a href="form.php" class="btn btn-light btn-sm">+ Tambah Data</a>
            </div>
            <div class="card-body">

                <!-- Form Search & Filter -->
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Cari NIM / Nama"
                            value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="fakultas" class="form-select">
                            <option value="">Pilih Fakultas</option>
                            <option value="Teknologi Industri" <?= (isset($_GET['fakultas']) && $_GET['fakultas'] == 'Teknologi Industri') ? 'selected' : '' ?>>Teknologi Industri
                            </option>
                            <option value="Ekonomi" <?= (isset($_GET['fakultas']) && $_GET['fakultas'] == 'Ekonomi') ? 'selected' : '' ?>>Ekonomi</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="kehadiran" class="form-select">
                            <option value="">Pilih Kehadiran</option>
                            <option value="hadir" <?= (isset($_GET['kehadiran']) && $_GET['kehadiran'] == 'hadir') ? 'selected' : '' ?>>Hadir</option>
                            <option value="tidak hadir" <?= (isset($_GET['kehadiran']) && $_GET['kehadiran'] == 'tidak hadir') ? 'selected' : '' ?>>Tidak Hadir</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                    <div class="col-md-1">
                        <a href="index.php" class="btn btn-secondary w-100">Reset</a>
                    </div>
                </form>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 shadow-sm border rounded"
                        style="background-color: #f8f9fa;">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Fakultas</th>
                                <th>Kehadiran</th>
                                <th>Nilai LP</th>
                                <th>Nilai LA</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($q) > 0) {
                                while ($r = mysqli_fetch_assoc($q)) {
                                    $badge = $r['Kehadiran'] == 'hadir' ? 'success' : 'danger';
                                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$r['nim']}</td>
                        <td>{$r['nama']}</td>
                        <td>{$r['alamat']}</td>
                        <td>{$r['fakultas']}</td>
                        <td><span class='badge bg-$badge'>{$r['Kehadiran']}</span></td>
                        <td>{$r['LP']}</td>
                        <td>{$r['LA']}</td>
                        <td>
                            <a href='form.php?op=edit&id={$r['id']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='?op=delete&id={$r['id']}' class='btn btn-danger btn-sm'
                               onclick=\"return confirm('Yakin mau hapus data ini?')\">Delete</a>
                        </td>
                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='9' class='text-center'>Data tidak ditemukan</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

</body>

</html>