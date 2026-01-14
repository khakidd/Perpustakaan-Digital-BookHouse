<?php
require '../auth_check.php';
include '../config/koneksi.php';

if ($_SESSION['role'] != 'member') { header("Location: ../index.php"); exit; }
$user_id = $_SESSION['id'];

$query = "SELECT loans.*, books.title, books.cover_image 
          FROM loans 
          JOIN books ON loans.book_id = books.id 
          WHERE loans.user_id = '$user_id' 
          ORDER BY loans.id DESC";
$result = mysqli_query($conn, $query);

include '../header.php';
$path = '../';
?>

<style>
    .print-header { display: none; }
    @media print {
        #sidebar, .navbar, .btn, .no-print { display: none !important; }
        .wrapper { display: block !important; }
        #content { margin: 0 !important; padding: 0 !important; }
        body { background-color: white !important; font-family: serif; color: black; }
        .card { border: none !important; box-shadow: none !important; }
        .print-header { display: block !important; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .table th { background-color: #ddd !important; color: black !important; border: 1px solid #000 !important; }
        .table td { border: 1px solid #000 !important; }
        a { text-decoration: none; color: black; }
    }
</style>

<div class="wrapper">
    <?php include '../sidebar.php'; ?>

    <div id="content">
        
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h3 class="fw-bold text-dark mb-1">Riwayat Peminjaman</h3>
                <p class="text-muted small">Pantau status peminjaman buku Anda di sini.</p>
            </div>
        </div>

        <div class="print-header">
            <h3>PERPUSTAKAAN DIGITAL</h3>
            <p>Laporan Riwayat Peminjaman - Member: <?= $_SESSION['nama'] ?></p>
        </div>

        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="px-4 py-3">Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th class="text-end px-4 no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            <?php if(!empty($row['cover_image'])): ?>
                                                <img src="../uploads/<?= $row['cover_image'] ?>" width="40" height="55" class="me-3 rounded shadow-sm no-print" style="object-fit:cover;">
                                            <?php endif; ?>
                                            <div>
                                                <span class="fw-bold text-dark d-block"><?= $row['title'] ?></span>
                                                <small class="text-muted">Ref: #<?= $row['id'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($row['loan_date'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['due_date'])) ?></td>
                                    <td>
                                        <?php 
                                            if($row['status'] == 'pending') echo '<span class="badge bg-warning text-dark rounded-pill">Menunggu</span>';
                                            elseif($row['status'] == 'borrowed') echo '<span class="badge bg-success rounded-pill">Dipinjam</span>';
                                            elseif($row['status'] == 'returned') echo '<span class="badge bg-primary rounded-pill">Dikembalikan</span>';
                                            elseif($row['status'] == 'rejected') echo '<span class="badge bg-danger rounded-pill">Ditolak</span>';
                                        ?>
                                    </td>
                                    <td class="text-end px-4 no-print">
                                        <?php if ($row['status'] == 'borrowed' || $row['status'] == 'returned'): ?>
                                            <a href="../cetak_struk.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                            </a>
                                        <?php else: ?>
                                            <small class="text-muted">-</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat peminjaman.</td></tr>
                            <?php endif; ?>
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