<?php
require '../auth_check.php';
include '../config/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? '';
$val = '';

if ($id) {
    $q = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id'");
    if (mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        $val = $row['name'];
    } else {
        echo "<script>alert('Data kategori tidak ditemukan!'); window.location='categories.php';</script>";
        exit;
    }
}

include '../header.php';
?>

<div class="wrapper">
    <?php include '../sidebar.php'; ?>

    <div id="content">

        <div class="mb-4">
            <a href="categories.php" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kategori
            </a>
            <h3 class="fw-bold text-dark mt-2"><?= $id ? 'Edit Kategori' : 'Tambah Kategori Baru' ?></h3>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card card-modern shadow-sm">
                    
                    <div class="card-header-modern bg-white text-center py-4 border-bottom border-light">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                            <i class="bi bi-tags-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Formulir Kategori</h5>
                        <p class="text-muted small mb-0">Kelompokkan buku agar mudah ditemukan.</p>
                    </div>

                    <div class="card-body p-4">
                        <form action="category_process.php" method="POST">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">NAMA KATEGORI <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-bookmark"></i></span>
                                    <input type="text" name="name" class="form-control border-start-0 ps-0" 
                                           placeholder="Contoh: Fiksi Ilmiah, Sejarah..." 
                                           value="<?= htmlspecialchars($val) ?>" required>
                                </div>
                                <div class="form-text text-muted" style="font-size: 11px;">
                                    Gunakan nama yang singkat dan jelas.
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="save" class="btn btn-primary rounded-pill fw-bold py-2 shadow-sm">
                                    <i class="bi bi-check-circle me-2"></i> Simpan Kategori
                                </button>
                                <a href="categories.php" class="btn btn-outline-secondary rounded-pill py-2 border-0">
                                    Batal
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>