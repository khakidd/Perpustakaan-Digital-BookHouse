<?php
require '../auth_check.php';
include '../config/koneksi.php';

if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

// Query Data
$query = "SELECT loans.*, users.nama as member_name, books.title as book_title, books.cover_image 
          FROM loans 
          JOIN users ON loans.user_id = users.id 
          JOIN books ON loans.book_id = books.id 
          ORDER BY FIELD(loans.status, 'pending', 'borrowed', 'returned', 'rejected'), loans.id DESC";
$result = mysqli_query($conn, $query);

include '../header.php';
$path = '../';
?>

<div class="wrapper">
    <?php include '../sidebar.php'; ?>

    <div id="content">
        
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1">Transaksi Peminjaman</h3>
            <p class="text-muted small">Kelola peminjaman masuk dan pengembalian buku.</p>
        </div>

        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th>Member & Buku</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th class="text-end px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="px-4"><small class="text-muted">#<?= $row['id'] ?></small></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="fw-bold text-dark"><?= $row['member_name'] ?></div>
                                            <small class="text-muted d-block text-truncate" style="max-width: 200px;"><?= $row['book_title'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small class="d-block text-muted">Pinjam: <span class="text-dark fw-bold"><?= date('d/m/Y', strtotime($row['loan_date'])) ?></span></small>
                                    <small class="d-block text-danger">Tempo: <?= date('d/m/Y', strtotime($row['due_date'])) ?></small>
                                </td>
                                <td>
                                    <?php 
                                        if($row['status'] == 'pending') echo '<span class="badge rounded-pill bg-warning text-dark px-3"><i class="bi bi-clock me-1"></i> Menunggu</span>';
                                        elseif($row['status'] == 'borrowed') echo '<span class="badge rounded-pill bg-success px-3"><i class="bi bi-book me-1"></i> Dipinjam</span>';
                                        elseif($row['status'] == 'returned') echo '<span class="badge rounded-pill bg-primary px-3"><i class="bi bi-check-circle me-1"></i> Selesai</span>';
                                        elseif($row['status'] == 'rejected') echo '<span class="badge rounded-pill bg-danger px-3"><i class="bi bi-x-circle me-1"></i> Ditolak</span>';
                                    ?>
                                </td>
                                <td><small class="text-muted fst-italic"><?= $row['notes'] ? $row['notes'] : '-' ?></small></td>
                                <td class="text-end px-4">
                                    <?php if($row['status'] == 'pending'): ?>
                                        <div class="btn-group shadow-sm">
                                            <a href="peminjaman_aksi.php?id=<?= $row['id'] ?>&aksi=approve" class="btn btn-sm btn-success" title="Terima" onclick="return confirm('ACC Peminjaman?')"><i class="bi bi-check-lg"></i></a>
                                            <a href="peminjaman_aksi.php?id=<?= $row['id'] ?>&aksi=reject&book_id=<?= $row['book_id'] ?>" class="btn btn-sm btn-danger" title="Tolak" onclick="return confirm('Tolak?')"><i class="bi bi-x-lg"></i></a>
                                        </div>
                                    <?php elseif($row['status'] == 'borrowed'): ?>
                                        <a href="peminjaman_aksi.php?id=<?= $row['id'] ?>&aksi=return&book_id=<?= $row['book_id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" onclick="return confirm('Proses pengembalian?')">
                                            <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small"><i class="bi bi-lock-fill"></i> Closed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>