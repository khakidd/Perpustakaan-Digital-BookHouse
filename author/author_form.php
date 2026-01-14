<?php
require '../auth_check.php';
include '../config/koneksi.php';

// Cek Admin
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? '';
$row = ['name' => '', 'bio' => ''];

if ($id) {
    $q = mysqli_query($conn, "SELECT * FROM authors WHERE id='$id'");
    $row = mysqli_fetch_assoc($q);
    if (!$row) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='authors.php';</script>";
        exit;
    }
}

include '../header.php';
?>

<div class="wrapper">
    <?php include '../sidebar.php'; ?>

    <div id="content">

        <div class="mb-4">
            <a href="authors.php" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Penulis
            </a>
            <h3 class="fw-bold text-dark mt-2"><?= $id ? 'Edit Penulis' : 'Tambah Penulis Baru' ?></h3>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card card-modern shadow-sm">
                    <div class="card-header-modern bg-white text-center py-4 border-bottom border-light">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-lines-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Formulir Data Penulis</h5>
                        <p class="text-muted small mb-0">Lengkapi profil penulis buku di bawah ini.</p>
                    </div>

                    <div class="card-body p-4">
                        <form action="author_process.php" method="POST">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">NAMA LENGKAP PENULIS <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-pen"></i></span>
                                    <input type="text" name="name" class="form-control border-start-0 ps-0" 
                                           placeholder="Contoh: Tere Liye, J.K. Rowling..." 
                                           value="<?= htmlspecialchars($row['name']) ?>" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">BIOGRAFI SINGKAT</label>
                                <textarea name="bio" class="form-control bg-light" rows="4" 
                                          placeholder="Tuliskan latar belakang singkat penulis..."><?= htmlspecialchars($row['bio']) ?></textarea>
                                <div class="form-text text-end"><small id="charCount">0</small> / 200 Karakter</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="save" class="btn btn-primary rounded-pill fw-bold py-2 shadow-sm">
                                    <i class="bi bi-save me-2"></i> Simpan Data Penulis
                                </button>
                                <a href="authors.php" class="btn btn-outline-secondary rounded-pill py-2 border-0">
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

<script>
    const bioInput = document.querySelector('textarea[name="bio"]');
    const charCount = document.getElementById('charCount');

    // Set nilai awal
    charCount.innerText = bioInput.value.length;

    bioInput.addEventListener('input', function() {
        charCount.innerText = this.value.length;
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>