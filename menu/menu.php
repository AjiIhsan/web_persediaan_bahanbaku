<?php
include '../koneksi.php';
$activePage = 'daftarmenu';
$pageTitle = "Daftar Menu - Sistem Informasi Persediaan Bahan Baku";

include '../layouts/header.php';
include '../layouts/sidebar.php';

// Ambil data semua menu
$query = mysqli_query($koneksi, "SELECT * FROM menu_header");
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Daftar Menu</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Daftar Menu</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">📋 List Menu Masakan</h5>
            <a href="tambah_menu.php" class="btn btn-success">+ Tambah Menu Baru</a>
        </div>

        <div class="row">
            <?php $no = 1;
            while ($menu = mysqli_fetch_assoc($query)) : ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($menu['nama_menu']) ?></h5>
                            <p class="card-text">
                                <strong>Harga:</strong>
                                <span class="badge bg-success fs-6">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></span>
                            </p>
                            <div class="mt-auto">
                                <a href="resep.php?id=<?= $menu['id_menu'] ?>" class="btn btn-sm btn-primary w-100 mb-2">
                                    Lihat Resep
                                </a>


                                <div class="d-flex justify-content-between">
                                    <a href="edit_menu.php?id=<?= $menu['id_menu'] ?>" class="btn btn-sm btn-warning w-100 me-1">Edit</a>
                                    <!-- Tombol Trigger Modal -->
                                    <button class="btn btn-sm btn-danger w-100 ms-1" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $menu['id_menu'] ?>">
                                        Hapus
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal Hapus -->
                <div class="modal fade" id="modalHapus<?= $menu['id_menu'] ?>" tabindex="-1" aria-labelledby="hapusModalLabel<?= $menu['id_menu'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="hapusModalLabel<?= $menu['id_menu'] ?>">Konfirmasi Hapus</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Apakah Anda yakin ingin menghapus menu "<strong><?= htmlspecialchars($menu['nama_menu']) ?></strong>"?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <a href="hapus_menu.php?id=<?= $menu['id_menu'] ?>" class="btn btn-danger">Ya, Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

            <?php if (mysqli_num_rows($query) === 0): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada menu yang tersedia.</div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>
<?php if (isset($_GET['status']) && isset($_GET['msg'])): ?>
    <script>
        Swal.fire({
            icon: '<?= ($_GET['status'] == 'success') ? 'success' : 'error' ?>',
            title: '<?= ($_GET['status'] == 'success') ? 'Berhasil' : 'Gagal' ?>',
            text: '<?= urldecode($_GET['msg']) ?>',
            showConfirmButton: false,
            timer: 1800
        });
    </script>
<?php endif; ?>