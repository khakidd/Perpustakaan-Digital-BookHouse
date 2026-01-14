<?php
// Deteksi jika variabel $path belum diset, maka defaultnya kosong
$path = $path ?? ''; 
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center gap-2">
        <i class="bi bi-book-half text-primary fs-3"></i>
        <h4 class="mb-0 fw-bold text-primary">BookHouse</h4>
    </div>

    <ul class="list-unstyled components">
        <p class="text-uppercase text-muted small fw-bold px-4 mb-2">Menu Utama</p>
        
        <li>
            <a href="<?= $path ?>index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-fill me-2"></i> Dashboard
            </a>
        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'member'): ?>
        <li>
            <a href="<?= $path ?>riwayat/riwayat.php" class="<?= $current_page == 'riwayat.php' ? 'active' : '' ?>">
                <i class="bi bi-clock-history me-2"></i> Riwayat & Status
            </a>
        </li>
        <?php endif; ?>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <li class="mt-3">
            <p class="text-uppercase text-muted small fw-bold px-4 mb-2">Administrator</p>
        </li>
        <li>
            <a href="<?= $path ?>book/book_form.php" class="<?= $current_page == 'book_form.php' ? 'active' : '' ?>">
                <i class="bi bi-plus-square me-2"></i> Input Buku
            </a>
        </li>
        <li>
            <a href="<?= $path ?>author/authors.php" class="<?= $current_page == 'authors.php' ? 'active' : '' ?>">
                <i class="bi bi-person-badge me-2"></i> Data Penulis
            </a>
        </li>
        <li>
            <a href="<?= $path ?>categories/categories.php" class="<?= $current_page == 'categories.php' ? 'active' : '' ?>">
                <i class="bi bi-tags me-2"></i> Kategori
            </a>
        </li>
        <li>
            <a href="<?= $path ?>peminjaman/peminjaman_list.php" class="<?= $current_page == 'peminjaman_list.php' ? 'active' : '' ?>">
                <i class="bi bi-list-check me-2"></i> Kelola Peminjaman
            </a>
        </li>
        <?php endif; ?>
        
        <li class="mt-4 border-top pt-3">
            <a href="<?= $path ?>logout.php" class="text-danger fw-bold">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </a>
        </li>
    </ul>
</nav>