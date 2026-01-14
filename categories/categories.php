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
                <h3 class="fw-bold text-dark mb-1">Kategori Buku</h3>
                <p class="text-muted small">Kelompokkan buku berdasarkan genre.</p>
            </div>
            <a href="category_form.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
            </a>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card card-modern">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="px-4 py-3" width="10%">ID</th>
                                    <th>Nama Kategori</th>
                                    <th class="text-end px-4" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                                while($row = mysqli_fetch_assoc($q)): ?>
                                <tr>
                                    <td class="px-4 text-muted">#<?= $row['id'] ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                            <?= $row['name'] ?>
                                        </span>
                                    </td>
                                    <td class="text-end px-4">
                                        <a href="category_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning rounded-circle me-1"><i class="bi bi-pencil-fill"></i></a>
                                        <a href="category_process.php?act=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Hapus kategori ini?')"><i class="bi bi-trash-fill"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card card-modern bg-primary text-white p-4">
                    <h5 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Info</h5>
                    <p class="small opacity-75">Menghapus kategori akan mempengaruhi buku yang terhubung dengan kategori tersebut. Pastikan kategori kosong sebelum menghapus.</p>
                </div>
            </div>
        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>