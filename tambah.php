<?php
require_once 'config/koneksi.php';
cek_login();

$error = $_SESSION['error_form'] ?? '';
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['error_form'], $_SESSION['old_input']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Prestasi - Manajemen Data Prestasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h5 class="fw-bold mb-0 text-white"><i class="bi bi-trophy-fill text-info me-2"></i>Prestasi Siswa</h5>
            <small class="text-secondary">SMKN 1 Purwosari</small>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="sidebar-link">
                <i class="bi bi-speedometer2"></i> Dashboard & Data
            </a>
            <a href="tambah.php" class="sidebar-link active">
                <i class="bi bi-plus-circle"></i> Tambah Prestasi
            </a>
            <hr class="border-secondary">
            <a href="logout.php" class="sidebar-link text-danger">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </nav>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <h5 class="fw-bold mb-0">Tambah Data Prestasi Siswa</h5>
            <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        </header>

        <main class="content-body">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card card-custom">
                        <div class="card-header bg-primary text-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Formulir Input Prestasi</h6>
                        </div>
                        <div class="card-body p-4">
                            <?php if ($error !== ''): ?>
                                <div class="alert alert-danger"><?= e($error) ?></div>
                            <?php endif; ?>

                            <form action="simpan.php" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Siswa <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_siswa" class="form-control" maxlength="100" placeholder="Contoh: Novi Nur Mumtazah" value="<?= e($old['nama_siswa'] ?? '') ?>" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                                        <input type="text" name="kelas" class="form-control" maxlength="30" placeholder="Contoh: XI RPL 1" value="<?= e($old['kelas'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                                        <input type="number" name="tahun" class="form-control" min="2000" max="<?= date('Y') ?>" value="<?= e($old['tahun'] ?? date('Y')) ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Prestasi / Kejuaraan <span class="text-danger">*</span></label>
                                    <input type="text" name="prestasi" class="form-control" maxlength="150" placeholder="Contoh: Juara 1 LKS Web Technologies" value="<?= e($old['prestasi'] ?? '') ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tingkat Kejuaraan <span class="text-danger">*</span></label>
                                    <select name="tingkat" class="form-select" required>
                                        <option value="">-- Pilih Tingkat --</option>
                                        <?php
                                        $daftar_tingkat = ['Sekolah', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional'];
                                        $selected_tingkat = $old['tingkat'] ?? '';
                                        foreach ($daftar_tingkat as $t):
                                        ?>
                                            <option value="<?= $t ?>" <?= $selected_tingkat === $t ? 'selected' : '' ?>><?= $t ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Keterangan Tambahan</label>
                                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Opsional: penyelenggara, medali, atau catatan lainnya"><?= e($old['keterangan'] ?? '') ?></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-save me-1"></i> Simpan Data
                                    </button>
                                    <a href="index.php" class="btn btn-secondary">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
