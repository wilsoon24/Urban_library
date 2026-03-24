<?php
// Aktifkan output buffering untuk mencegah header already sent
ob_start();
session_start();
require_once '../config/database.php';

// Cek login admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

// Inisialisasi variabel
$errors = [];
$old_input = [];

// Ambil data anggota aktif dan buku tersedia (cukup sekali di awal)
$anggota_list = $conn->query("SELECT id_anggota, nama_lengkap, email FROM anggota WHERE status = 'Aktif' ORDER BY nama_lengkap");
$buku_list = $conn->query("SELECT id_buku, judul, penulis, stok FROM buku WHERE stok > 0 ORDER BY judul");

// Proses form jika POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan sanitasi input
    $id_anggota = isset($_POST['id_anggota']) ? intval($_POST['id_anggota']) : 0;
    $id_buku    = isset($_POST['id_buku']) ? intval($_POST['id_buku']) : 0;
    $tanggal_pinjam = isset($_POST['tanggal_pinjam']) ? sanitize($_POST['tanggal_pinjam']) : '';
    $tanggal_kembali = isset($_POST['tanggal_kembali']) ? sanitize($_POST['tanggal_kembali']) : '';

    // Simpan input untuk ditampilkan kembali jika error
    $old_input = [
        'id_anggota' => $id_anggota,
        'id_buku'    => $id_buku,
        'tanggal_pinjam' => $tanggal_pinjam,
        'tanggal_kembali' => $tanggal_kembali
    ];

    // Validasi
    if ($id_anggota <= 0) $errors[] = 'Anggota harus dipilih.';
    if ($id_buku <= 0) $errors[] = 'Buku harus dipilih.';
    if (empty($tanggal_pinjam)) $errors[] = 'Tanggal pinjam harus diisi.';
    if (empty($tanggal_kembali)) $errors[] = 'Tanggal kembali harus diisi.';

    if (!empty($tanggal_pinjam) && !empty($tanggal_kembali)) {
        $tgl_pinjam = strtotime($tanggal_pinjam);
        $tgl_kembali = strtotime($tanggal_kembali);
        if ($tgl_kembali < $tgl_pinjam) {
            $errors[] = 'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
        }
        $diff_hari = ($tgl_kembali - $tgl_pinjam) / (60 * 60 * 24);
        if ($diff_hari > 14) {
            $errors[] = 'Maksimal peminjaman adalah 14 hari.';
        }
    }

    // Cek stok buku
    if ($id_buku > 0) {
        $stok_query = $conn->query("SELECT stok FROM buku WHERE id_buku = $id_buku");
        if ($stok_query && $stok_query->num_rows > 0) {
            $stok = $stok_query->fetch_assoc()['stok'];
            if ($stok < 1) {
                $errors[] = 'Stok buku tidak tersedia.';
            }
        } else {
            $errors[] = 'Buku tidak ditemukan.';
        }
    }

    // Jika tidak ada error, proses transaksi
    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            // Insert transaksi
            $query = "INSERT INTO transaksi (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                      VALUES ($id_anggota, $id_buku, '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')";
            if (!$conn->query($query)) {
                throw new Exception('Gagal menyimpan transaksi: ' . $conn->error);
            }

            // Kurangi stok buku
            $update = "UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku";
            if (!$conn->query($update)) {
                throw new Exception('Gagal mengupdate stok: ' . $conn->error);
            }

            $conn->commit();

            // Set session success dan redirect
            $_SESSION['success'] = 'Transaksi peminjaman berhasil dibuat!';
            header('Location: transaksi.php');
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}

// Ambil ulang data anggota dan buku untuk form (jika terjadi error, query di atas sudah habis)
$anggota_list = $conn->query("SELECT id_anggota, nama_lengkap, email FROM anggota WHERE status = 'Aktif' ORDER BY nama_lengkap");
$buku_list = $conn->query("SELECT id_buku, judul, penulis, stok FROM buku WHERE stok > 0 ORDER BY judul");
?>
<?php
$page_title = 'Tambah Transaksi';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Tambah Transaksi Baru</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <!-- TOMBOL KEMBALI: link biasa, tanpa JavaScript -->
        <a href="transaksi.php" class="btn btn-secondary-custom">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Transaksi
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-exchange-alt me-2"></i>Form Transaksi Peminjaman</h5>
            </div>
            <div class="card-body">
                <!-- Pesan Error -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="formTransaksi" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_anggota" class="form-label">
                                <i class="fas fa-user me-1"></i> Anggota <span class="text-danger">*</span>
                            </label>
                            <select class="form-control form-control-custom" id="id_anggota" name="id_anggota" required>
                                <option value="">-- Pilih Anggota --</option>
                                <?php if ($anggota_list && $anggota_list->num_rows > 0): ?>
                                    <?php while ($anggota = $anggota_list->fetch_assoc()): ?>
                                        <?php $selected = (isset($old_input['id_anggota']) && $old_input['id_anggota'] == $anggota['id_anggota']) ? 'selected' : ''; ?>
                                        <option value="<?php echo $anggota['id_anggota']; ?>" <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($anggota['nama_lengkap']); ?> 
                                            (<?php echo htmlspecialchars($anggota['email']); ?>)
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                            <div class="invalid-feedback">Silakan pilih anggota.</div>
                            <small class="text-muted">Hanya menampilkan anggota dengan status Aktif</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="id_buku" class="form-label">
                                <i class="fas fa-book me-1"></i> Buku <span class="text-danger">*</span>
                            </label>
                            <select class="form-control form-control-custom" id="id_buku" name="id_buku" required>
                                <option value="">-- Pilih Buku --</option>
                                <?php if ($buku_list && $buku_list->num_rows > 0): ?>
                                    <?php while ($buku = $buku_list->fetch_assoc()): ?>
                                        <?php $selected = (isset($old_input['id_buku']) && $old_input['id_buku'] == $buku['id_buku']) ? 'selected' : ''; ?>
                                        <option value="<?php echo $buku['id_buku']; ?>" <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($buku['judul']); ?> - 
                                            <?php echo htmlspecialchars($buku['penulis']); ?> 
                                            (Stok: <?php echo $buku['stok']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                            <div class="invalid-feedback">Silakan pilih buku.</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_pinjam" class="form-label">
                                <i class="fas fa-calendar-plus me-1"></i> Tanggal Pinjam <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control form-control-custom" id="tanggal_pinjam" name="tanggal_pinjam" 
                                   value="<?php echo isset($old_input['tanggal_pinjam']) ? htmlspecialchars($old_input['tanggal_pinjam']) : date('Y-m-d'); ?>" 
                                   required>
                            <div class="invalid-feedback">Tanggal pinjam harus diisi.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tanggal_kembali" class="form-label">
                                <i class="fas fa-calendar-check me-1"></i> Tanggal Kembali <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control form-control-custom" id="tanggal_kembali" name="tanggal_kembali" 
                                   value="<?php echo isset($old_input['tanggal_kembali']) ? htmlspecialchars($old_input['tanggal_kembali']) : date('Y-m-d', strtotime('+7 days')); ?>" 
                                   required>
                            <div class="invalid-feedback">Tanggal kembali harus diisi.</div>
                            <small class="text-muted"><i class="fas fa-info-circle"></i> Maksimal 14 hari peminjaman.</small>
                        </div>
                    </div>

                    <!-- Informasi Peminjaman -->
                    <div class="alert alert-info alert-custom mt-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-info-circle fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading mb-1">Ketentuan Peminjaman</h6>
                                <p class="mb-0 small">
                                    • Denda keterlambatan: Rp 5.000 per hari<br>
                                    • Masa peminjaman maksimal 14 hari<br>
                                    • Pastikan stok buku tersedia sebelum melakukan transaksi
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <!-- Tombol Batal (link biasa, tidak ada JavaScript) -->
                        <a href="transaksi.php" class="btn btn-secondary-custom">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <!-- Tombol Simpan -->
                        <button type="submit" class="btn btn-primary-custom" id="btnSimpan">
                            <i class="fas fa-save me-1"></i> Buat Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        'use strict';

        // Ambil elemen form dan input
        const form = document.getElementById('formTransaksi');
        const tanggalPinjam = document.getElementById('tanggal_pinjam');
        const tanggalKembali = document.getElementById('tanggal_kembali');

        // Set min tanggal pinjam = hari ini
        const today = new Date().toISOString().split('T')[0];
        if (tanggalPinjam) tanggalPinjam.min = today;

        // Fungsi update batas tanggal kembali
        function updateTanggalKembali() {
            if (!tanggalPinjam.value) return;

            const pinjamDate = new Date(tanggalPinjam.value);
            const minDate = new Date(pinjamDate);
            minDate.setDate(minDate.getDate() + 1); // H+1
            const maxDate = new Date(pinjamDate);
            maxDate.setDate(maxDate.getDate() + 14); // H+14

            tanggalKembali.min = minDate.toISOString().split('T')[0];
            tanggalKembali.max = maxDate.toISOString().split('T')[0];

            // Jika tanggal kembali saat ini kurang dari min, set ke min
            if (tanggalKembali.value) {
                const kembaliDate = new Date(tanggalKembali.value);
                if (kembaliDate < minDate) {
                    tanggalKembali.value = minDate.toISOString().split('T')[0];
                } else if (kembaliDate > maxDate) {
                    tanggalKembali.value = maxDate.toISOString().split('T')[0];
                }
            }
        }

        // Event listener
        if (tanggalPinjam) {
            tanggalPinjam.addEventListener('change', updateTanggalKembali);
            // Panggil sekali saat halaman dimuat
            if (tanggalPinjam.value) updateTanggalKembali();
        }

        // Bootstrap 5 validation style (opsional)
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            } else {
                // Konfirmasi sebelum submit
                if (!confirm('Apakah Anda yakin ingin membuat transaksi peminjaman ini?')) {
                    event.preventDefault();
                    return false;
                }
            }
            form.classList.add('was-validated');
        }, false);

    })();
</script>

<?php
include '../includes/footer.php';
ob_end_flush(); // Kirim buffer output
?>