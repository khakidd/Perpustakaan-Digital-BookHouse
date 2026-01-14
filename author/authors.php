<?php
require '../auth_check.php'; 
include '../config/koneksi.php';
include '../header.php';
$path = '../';
?>

<div class="wrapper">
    <?php include '../sidebar.php'; ?>

    <div id="content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Data Penulis</h3>
                <p class="text-muted small">Kelola data penulis buku di perpustakaan.</p>
            </div>
            <a href="author_form.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Penulis
            </a>
        </div>

        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th>Nama Penulis</th>
                                <th>Biografi Singkat</th>
                                <th class="text-end px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($conn, "SELECT * FROM authors ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($q)): ?>
                            <tr>
                                <td class="px-4 text-muted">#<?= $row['id'] ?></td>
                                <td class="fw-bold text-dark">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <?= $row['name'] ?>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= substr($row['bio'], 0, 50) . '...' ?></td>
                                <td class="text-end px-4">
                                    <a href="author_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning rounded-circle me-1" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <a href="author_process.php?act=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Hapus penulis ini?')" title="Hapus"><i class="bi bi-trash-fill"></i></a>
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