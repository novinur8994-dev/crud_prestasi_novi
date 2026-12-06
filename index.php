<?php
require_once 'config/koneksi.php';
cek_login();

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);

$cari = trim($_GET['cari'] ?? '');

$sql = "SELECT * FROM tb_prestasi";
$param = [];
if ($cari !== '') {
    $sql .= " WHERE nama_siswa LIKE ? OR kelas LIKE ? OR prestasi LIKE ? OR tingkat LIKE ?";
    $keyword = "%" . $cari . "%";
    $param = [$keyword, $keyword, $keyword, $keyword];
}
$sql .= " ORDER BY id_prestasi DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($param)) {
    mysqli_stmt_bind_param($stmt, "ssss", $param[0], $param[1], $param[2], $param[3]);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Statistik Dashboard
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tb_prestasi");
$total_prestasi = mysqli_fetch_assoc($q_total)['total'] ?? 0;

$q_nasional = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tb_prestasi WHERE tingkat IN ('Nasional', 'Internasional')");
$total_nasional = mysqli_fetch_assoc($q_nasional)['total'] ?? 0;

$q_siswa = mysqli_query($koneksi, "SELECT COUNT(DISTINCT nama_siswa) AS total FROM tb_prestasi");
$total_siswa = mysqli_fetch_assoc($q_siswa)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Data Prestasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h5 class="fw-bold mb-0 text-white"><i class="bi bi-trophy-fill text-info me-2"></i>Prestasi Siswa</h5>
            <small class="text-secondary">SMKN 1 Purwosari</small>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="sidebar-link active">
                <i class="bi bi-speedometer2"></i> Dashboard & Data
            </a>
            <a href="tambah.php" class="sidebar-link">
                <i class="bi bi-plus-circle"></i> Tambah Prestasi
            </a>
            <hr class="border-secondary">
            <a href="logout.php" class="sidebar-link text-danger" onclick="return confirm('Yakin ingin keluar dari aplikasi?')">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <header class="topbar">
            <div>
                <h5 class="fw-bold mb-0">Dashboard Manajemen Prestasi Siswa</h5>
                <small class="text-muted">Tahun Ajaran 2026/2027</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                    <i class="bi bi-person-circle me-1"></i> <?= e($_SESSION['nama_admin'] ?? 'Admin') ?>
                </span>
            </div>
        </header>

        <main class="content-body">
            <?php if ($pesan !== ''): ?>
                <div class="alert alert-<?= e($jenis) ?> alert-dismissible fade show">
                    <?= e($pesan) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Ringkasan Statistik -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card stat-card bg-ocean-1 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-white-50">Total Prestasi Tercatat</div>
                                <h2 class="fw-bold mb-0 mt-1"><?= $total_prestasi ?></h2>
                            </div>
                            <i class="bi bi-award fs-1 text-info opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card bg-ocean-2 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-white-50">Tingkat Nasional / Internasional</div>
                                <h2 class="fw-bold mb-0 mt-1"><?= $total_nasional ?></h2>
                            </div>
                            <i class="bi bi-globe-asia-australia fs-1 text-white opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card bg-ocean-3 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-white-50">Jumlah Siswa Berprestasi</div>
                                <h2 class="fw-bold mb-0 mt-1"><?= $total_siswa ?></h2>
                            </div>
                            <i class="bi bi-people-fill fs-1 text-white opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Prestasi -->
            <div class="card card-custom">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="fw-bold mb-0"><i class="bi bi-table me-2 text-primary"></i>Daftar Prestasi Siswa</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <form method="GET" action="index.php" class="d-flex gap-2">
                            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari siswa / prestasi..." value="<?= e($cari) ?>">
                            <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
                            <?php if ($cari !== ''): ?>
                                <a href="index.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                            <?php endif; ?>
                        </form>
                        <a href="tambah.php" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Data
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="60" class="text-center">No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Prestasi</th>
                                    <th>Tingkat</th>
                                    <th class="text-center">Tahun</th>
                                    <th width="160" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($result) > 0):
                                    while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= e($row['nama_siswa']) ?></td>
                                    <td><span class="badge bg-secondary"><?= e($row['kelas']) ?></span></td>
                                    <td>
                                        <div><?= e($row['prestasi']) ?></div>
                                        <?php if (!empty($row['keterangan'])): ?>
                                            <small class="text-muted"><?= e($row['keterangan']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-info text-dark"><?= e($row['tingkat']) ?></span></td>
                                    <td class="text-center"><?= e($row['tahun']) ?></td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id_prestasi'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data prestasi siswa ini?')">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="id" value="<?= $row['id_prestasi'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Data prestasi siswa tidak ditemukan.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
