<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require '../auth_check.php';
include '../config/koneksi.php';

if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

$id = $_GET['id'] ?? '';

// DATA KOSONG
$book = [
    'title' => '', 'isbn' => '', 'description' => '', 
    'publish_year' => '', 'stock_total' => '', 'stock_available' => '',
    'author_id' => '', 'category_id' => '', 'cover_image' => '' 
];

// EDIT DATA
if ($id && !isset($_SESSION['old_data'])) {
    $q = mysqli_query($conn, "SELECT * FROM books WHERE id='$id'");
    $book = mysqli_fetch_assoc($q);
}

if (isset($_SESSION['old_data'])) {
    $book = array_merge($book, $_SESSION['old_data']);
    $book['author_id'] = $_SESSION['old_data']['author_id'];
    $book['category_id'] = $_SESSION['old_data']['category_id'];
}

$authors = mysqli_query($conn, "SELECT * FROM authors");
$categories = mysqli_query($conn, "SELECT * FROM categories");

include '../header.php';
$path = '../';
?>

<div class="wrapper">
    <?php include '../sidebar.php'; ?>

    <div id="content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="../index.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Kembali</a>
                <h3 class="fw-bold text-dark mt-1"><?= $id ? 'Edit Data Buku' : 'Tambah Buku Baru' ?></h3>
            </div>
        </div>

        <?php if (isset($_SESSION['errors'])): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi Kesalahan:</strong>
                <ul class="mb-0 mt-2 small">
                    <?php foreach ($_SESSION['errors'] as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>

        <form action="book_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="old_cover" value="<?= $book['cover_image'] ?? '' ?>">

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card card-modern h-100">
                        <div class="card-body text-center p-4 d-flex flex-column justify-content-center align-items-center">
                            <h6 class="fw-bold text-muted mb-3">COVER BUKU</h6>
                            
                            <div class="position-relative mb-3 group-hover-img">
                                <?php 
                                    $imgSrc = (!empty($book['cover_image']) && file_exists('../uploads/'.$book['cover_image'])) 
                                              ? '../uploads/'.$book['cover_image'] 
                                              : 'https://via.placeholder.com/150x220?text=No+Cover';
                                ?>
                                <img id="preview" src="<?= $imgSrc ?>" class="rounded shadow border" style="width: 160px; height: 230px; object-fit: cover;">
                            </div>

                            <label class="btn btn-outline-primary btn-sm rounded-pill px-4 mt-2">
                                <i class="bi bi-upload me-2"></i> Pilih Gambar
                                <input type="file" name="cover_image" class="d-none" accept="image/png, image/jpeg" onchange="previewImage(event)">
                            </label>
                            <small class="text-muted mt-2" style="font-size: 11px;">Max 2MB (JPG/PNG)</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card card-modern">
                        <div class="card-header-modern bg-white">
                            <i class="bi bi-journal-text me-2"></i>Informasi Detail Buku
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-secondary">JUDUL BUKU <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" placeholder="Masukkan judul buku..." value="<?= htmlspecialchars($book['title']) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">ISBN</label>
                                    <input type="text" name="isbn" class="form-control" placeholder="Angka 10-13 digit" 
                                           value="<?= htmlspecialchars($book['isbn']) ?>" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">PENULIS <span class="text-danger">*</span></label>
                                    <select name="author_id" class="form-select" required>
                                        <option value="">-- Pilih Penulis --</option>
                                        <?php foreach ($authors as $a): ?>
                                            <option value="<?= $a['id'] ?>" <?= $book['author_id'] == $a['id'] ? 'selected' : '' ?>><?= $a['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">KATEGORI <span class="text-danger">*</span></label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach ($categories as $c): ?>
                                            <option value="<?= $c['id'] ?>" <?= $book['category_id'] == $c['id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">DESKRIPSI SINGKAT</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Sinopsis buku..."><?= htmlspecialchars($book['description']) ?></textarea>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <h6 class="fw-bold text-primary mb-3 small"><i class="bi bi-box-seam me-2"></i>DATA INVENTARIS</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">TAHUN TERBIT</label>
                                    <input type="number" name="publish_year" class="form-control" placeholder="YYYY" value="<?= $book['publish_year'] ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">TOTAL STOK</label>
                                    <input type="number" name="stock_total" id="stock_total" class="form-control" value="<?= $book['stock_total'] ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">STOK TERSEDIA</label>
                                    <input type="number" name="stock_available" id="stock_available" class="form-control bg-light" value="<?= $book['stock_available'] ?>" required>
                                    <div class="form-text" style="font-size: 11px;">Biasanya sama dengan total saat awal.</div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-5">
                                <a href="../index.php" class="btn btn-light rounded-pill px-4">Batal</a>
                                <button type="submit" name="save" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                    <i class="bi bi-save me-2"></i>Simpan Data
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
    
    // Auto fill stock available jika input total diisi (hanya saat tambah baru)
    <?php if(!$id): ?>
    document.getElementById('stock_total').addEventListener('input', function() {
        document.getElementById('stock_available').value = this.value;
    });
    <?php endif; ?>
</script>

<?php 
unset($_SESSION['old_data']); 
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>