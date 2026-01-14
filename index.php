<?php
require 'auth_check.php';
include 'config/koneksi.php';

// LOGIKA PENCARIAN & DATA
$search_keyword = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : "";
$search_query = "";

// AMBIL BUKU ACAK
$q_blind = mysqli_query($conn, "SELECT * FROM books WHERE stock_available > 0 ORDER BY RAND() LIMIT 1");
$blind_book = mysqli_fetch_assoc($q_blind);

if ($search_keyword) {
    $search_query = " AND (books.title LIKE '%$search_keyword%' OR authors.name LIKE '%$search_keyword%' OR categories.name LIKE '%$search_keyword%')";
}

$query = "SELECT books.*, authors.name as author_name, categories.name as category_name 
          FROM books 
          JOIN authors ON books.author_id = authors.id 
          JOIN categories ON books.category_id = categories.id 
          WHERE 1=1 $search_query 
          ORDER BY books.id DESC";
$result = mysqli_query($conn, $query);
$isAdmin = ($_SESSION['role'] == 'admin');

include 'header.php';
?>

<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="content">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold text-dark mb-0">Dashboard</h2>
                <p class="text-muted">Selamat datang kembali, <span class="text-primary fw-bold"><?= $_SESSION['nama'] ?></span>!</p>
            </div>
            
            <div class="d-flex align-items-center gap-3 bg-white p-2 px-3 rounded-pill shadow-sm">
                <div class="text-end lh-1">
                    <span class="d-block fw-bold text-dark small"><?= $_SESSION['nama'] ?></span>
                    <small class="text-muted" style="font-size: 10px;"><?= strtoupper($_SESSION['role']) ?></small>
                </div>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-size: 14px;">
                    <?= substr($_SESSION['nama'], 0, 1) ?>
                </div>
            </div>
        </div>

        

        <div class="row mb-5">
            <div class="col-md-8 mx-auto">
                <form action="" method="GET" class="position-relative">
                    <input type="text" name="cari" class="form-control search-modern" placeholder="Cari buku, penulis, atau kategori favoritmu..." value="<?= htmlspecialchars($search_keyword) ?>">
                    <button type="submit" class="btn btn-primary position-absolute rounded-pill px-4" style="right: 5px; top: 5px; bottom: 5px;">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <?php if ($isAdmin): ?>
            <div class="card card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-table me-2"></i>Data Buku Perpustakaan</span>
                    <a href="book/book_form.php" class="btn btn-primary btn-sm rounded-pill px-3"><i class="bi bi-plus-lg"></i> Tambah Data</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="px-4 py-3">Buku</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th class="text-end px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            <?php if ($row['cover_image']): ?>
                                                <img src="uploads/<?= $row['cover_image'] ?>" class="rounded shadow-sm me-3" width="50" height="70" style="object-fit:cover;">
                                            <?php else: ?>
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center me-3 text-muted" style="width:50px; height:70px;"><i class="bi bi-image"></i></div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-bold text-dark"><?= $row['title'] ?></div>
                                                <small class="text-muted"><?= $row['author_name'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-primary border border-primary"><?= $row['category_name'] ?></span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px; width: 80px;">
                                                <?php $persen = ($row['stock_total'] > 0) ? ($row['stock_available'] / $row['stock_total']) * 100 : 0; ?>
                                                <div class="progress-bar bg-<?= $persen < 20 ? 'danger' : 'success' ?>" role="progressbar" style="width: <?= $persen ?>%"></div>
                                            </div>
                                            <small class="fw-bold text-muted"><?= $row['stock_available'] ?></small>
                                        </div>
                                    </td>
                                    <td class="text-end px-4">
                                        <a href="book/book_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning rounded-circle"><i class="bi bi-pencil-fill"></i></a>
                                        <a href="book/book_hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Hapus?')"><i class="bi bi-trash-fill"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <?php if (!empty($search_keyword)): ?>
                <p class="mb-4">Menampilkan hasil pencarian: <strong>"<?= htmlspecialchars($search_keyword) ?>"</strong> <a href="index.php" class="text-decoration-none ms-2">(Reset)</a></p>
            <?php endif; ?>

            <?php if($blind_book): ?>
                <div class="card border-0 shadow-lg mb-4 text-white position-relative overflow-hidden" 
                    style="background: linear-gradient(135deg, #2c3e50, #4ca1af);">
                    
                    <div style="position: absolute; top: -20px; right: -20px; font-size: 150px; opacity: 0.1; font-weight: bold;">?</div>

                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold text-uppercase mb-3" style="letter-spacing: 2px;">
                            <i class="bi bi-gift-fill me-2"></i>Blind Date with a Book
                        </h5>
                        
                        <div class="bg-white bg-opacity-10 rounded-3 p-4 mx-auto mb-3 d-flex align-items-center justify-content-center" 
                            style="width: 120px; height: 160px; border: 2px dashed rgba(255,255,255,0.3);">
                            <i class="bi bi-question-lg" style="font-size: 3rem;"></i>
                        </div>

                        <p class="small mb-2 opacity-75">Jangan nilai buku dari covernya.</p>
                        <p class="fw-bold fs-5 fst-italic">"???"</p>
                        
                        <div class="mb-4">
                            <?php 
                            $cat_id = $blind_book['id'];
                            $q_cat = mysqli_query($conn, "SELECT name FROM categories WHERE id='$cat_id'");
                            $d_cat = mysqli_fetch_assoc($q_cat);
                            $kategori_misteri = $d_cat['name_category'] ?? 'Genre Misterius';
                            ?>
                            <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm">
                                Genre: <?= $kategori_misteri ?>
                            </span>
                        </div>

                        <button type="button" class="btn btn-warning fw-bold w-50 rounded-pill shadow-sm pulse-animation" 
                                data-bs-toggle="modal" data-bs-target="#modalBlindDate">
                            Buka Bungkusnya! 🎁
                        </button>
                    </div>
                </div>

                <div class="modal fade" id="modalBlindDate" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content text-center p-4 confetti-bg">
                            <div class="modal-header border-0 justify-content-end p-0">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <h3 class="fw-bold text-primary mb-3">Surprise!! 🎉</h3>
                                <p>Jodoh bukumu hari ini adalah:</p>
                                
                                <img src="uploads/<?= $blind_book['cover_image'] ?>" class="img-fluid rounded shadow mb-3" 
                                    style="max-height: 250px;">
                                
                                <h4 class="fw-bold"><?= $blind_book['title'] ?></h4>
                                <p class="text-muted"><?= $blind_book['description'] ?></p>
                                
                                <hr>
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                                    <a href="pinjam/pinjam_form.php?book_id=<?= $blind_book['id'] ?>" class="btn btn-primary rounded-pill px-4">Pinjam Sekarang</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                .pulse-animation {
                    animation: pulse 2s infinite;
                }
                @keyframes pulse {
                    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
                    70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
                    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
                }
                </style>
                <?php endif; ?>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col">
                    <div class="card card-modern h-100 position-relative group-hover">
                        <div class="position-absolute top-0 end-0 m-3 z-1">
                            <?php if($row['stock_available'] > 0): ?>
                                <span class="badge bg-success bg-gradient shadow-sm rounded-pill">Available</span>
                            <?php else: ?>
                                <span class="badge bg-danger bg-gradient shadow-sm rounded-pill">Habis</span>
                            <?php endif; ?>
                        </div>

                        <div style="height: 250px; overflow: hidden; background: #f0f0f0;">
                            <?php if ($row['cover_image']): ?>
                                <img src="uploads/<?= $row['cover_image'] ?>" class="w-100 h-100" style="object-fit: cover; transition: 0.3s;">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-book fs-1"></i></div>
                            <?php endif; ?>
                        </div>

                        <div class="card-body d-flex flex-column p-4">
                            <small class="text-primary fw-bold text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 1px;"><?= $row['category_name'] ?></small>
                            <h5 class="card-title fw-bold text-dark mb-1 text-truncate"><?= $row['title'] ?></h5>
                            <p class="text-muted small mb-4"><?= $row['author_name'] ?></p>
                            
                            <div class="mt-auto">
                                <?php if ($row['stock_available'] > 0): ?>
                                    <a href="pinjam/pinjam_form.php?book_id=<?= $row['id'] ?>" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">Pinjam Buku</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100 rounded-pill" disabled>Stok Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <?php if(mysqli_num_rows($result) == 0): ?>
                <div class="text-center py-5">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/search-result-not-found-2130361-1800925.png" width="200" alt="Not Found" style="opacity: 0.7;">
                    <h5 class="text-muted mt-3">Buku tidak ditemukan</h5>
                    <p class="text-black-50">Coba kata kunci lain atau periksa ejaanmu.</p>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>