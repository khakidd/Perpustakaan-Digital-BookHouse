<?php
require '../auth_check.php';
include '../config/koneksi.php';

if ($_SESSION['role'] != 'member') {
    echo "<script>alert('Hanya member yang bisa meminjam buku!'); window.location='index.php';</script>";
    exit;
}

if (!isset($_GET['book_id'])) {
    header("Location: index.php");
    exit;
}
$book_id = $_GET['book_id'];

// Ambil Data Buku
$query = "SELECT books.*, authors.name as author_name, categories.name as category_name 
          FROM books 
          JOIN authors ON books.author_id = authors.id 
          JOIN categories ON books.category_id = categories.id 
          WHERE books.id = '$book_id'";
$result = mysqli_query($conn, $query);
$book = mysqli_fetch_assoc($result);

// Cek Ketersediaan
if (!$book || $book['stock_available'] <= 0) {
    echo "<script>alert('Maaf, buku tidak ditemukan atau stok sedang habis!'); window.location='index.php';</script>";
    exit;
}

$today = date('Y-m-d');
$max_date = date('Y-m-d', strtotime('+7 days'));

include '../header.php';
$path = '../';
?>

<div class="wrapper">
    <?php include '../sidebar.php'; ?>

    <div id="content">

        <div class="mb-4">
            <a href="../index.php" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
            <h3 class="fw-bold mt-2">Formulir Peminjaman</h3>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">
                
                <div class="card card-modern overflow-hidden">
                    <div class="row g-0">
                        
                        <div class="col-md-5 bg-light d-flex flex-column align-items-center justify-content-center p-5 text-center border-end">
                            <div class="mb-4 position-relative">
                                <?php if ($book['cover_image']): ?>
                                    <img src="../uploads/<?= $book['cover_image'] ?>" class="rounded shadow-lg" style="width: 180px; height: 260px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-white rounded shadow-lg d-flex align-items-center justify-content-center text-muted border" style="width: 180px; height: 260px;">
                                        <i class="bi bi-book display-1 opacity-25"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <h5 class="fw-bold text-dark mb-1"><?= $book['title'] ?></h5>
                            <p class="text-muted mb-2"><?= $book['author_name'] ?></p>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3">
                                <?= $book['category_name'] ?>
                            </span>
                        </div>

                        <div class="col-md-7 p-5">
                            <h5 class="fw-bold mb-4 text-primary">Detail Peminjaman</h5>
                            
                            <form action="pinjam_proses.php" method="POST" onsubmit="return validateDate()">
                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small fw-bold">TANGGAL PINJAM</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar-check"></i></span>
                                            <input type="text" class="form-control bg-white border-start-0" value="<?= date('d F Y') ?>" readonly>
                                        </div>
                                        <input type="hidden" name="loan_date" id="loan_date" value="<?= $today ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small fw-bold text-primary">TANGGAL KEMBALI</label>
                                        <input type="date" name="due_date" id="due_date" 
                                               class="form-control border-primary" 
                                               min="<?= $today ?>" 
                                               max="<?= $max_date ?>" 
                                               required>
                                        <div class="form-text text-danger d-none" id="dateAlert">
                                            <i class="bi bi-exclamation-circle"></i> Maksimal 7 hari!
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label text-muted small fw-bold">CATATAN (OPSIONAL)</label>
                                    <textarea name="notes" class="form-control bg-light" rows="3" placeholder="Contoh: Untuk keperluan tugas akhir..."></textarea>
                                </div>

                                <div class="card bg-light border-0 p-3 mb-4 rounded-3">
                                    <label class="small fw-bold text-muted mb-2">VERIFIKASI KEAMANAN</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <img src="../captcha.php" id="captchaPinjam" class="rounded border shadow-sm" style="height: 45px;">
                                            <button type="button" class="btn btn-sm btn-light position-absolute top-0 end-0 translate-middle-y shadow-sm rounded-circle border" 
                                                    style="width:20px; height:20px; padding:0; right:-5px !important;"
                                                    onclick="document.getElementById('captchaPinjam').src='captcha.php?'+Date.now()"
                                                    title="Refresh Captcha">
                                                <i class="bi bi-arrow-clockwise" style="font-size: 10px;"></i>
                                            </button>
                                        </div>
                                        
                                        <div class="flex-grow-1">
                                            <input type="text" name="kode_captcha" class="form-control" placeholder="Ketik kode di gambar..." required autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="../index.php" class="btn btn-light rounded-pill px-4 fw-bold text-muted">Batal</a>
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                        Konfirmasi <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function validateDate() {
        const loanDate = new Date(document.getElementById('loan_date').value);
        const dueDate = new Date(document.getElementById('due_date').value);
        const alertBox = document.getElementById('dateAlert');

        // Hitung selisih hari
        const diffTime = Math.abs(dueDate - loanDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 

        if (diffDays > 7) {
            alertBox.classList.remove('d-none');
            // Shake effect logic bisa ditambahkan disini
            alert('Maksimal peminjaman hanya 7 hari!');
            return false;
        }
        return true;
    }

    // Auto-set tanggal kembali ke 3 hari ke depan (Default UX)
    document.addEventListener("DOMContentLoaded", function() {
        let date = new Date();
        date.setDate(date.getDate() + 3);
        let output = date.toISOString().split('T')[0];
        document.getElementById("due_date").value = output;
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>