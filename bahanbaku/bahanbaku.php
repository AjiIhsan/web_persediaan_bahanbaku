<?php
include '../koneksi.php';
$activePage = 'bahanbaku';
$pageTitle = "Data Bahan Baku - Sistem Informasi";

include '../layouts/header.php';
include '../layouts/sidebar.php';

$bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku");

/**
 * Konversi jumlah bahan ke satuan kecil jika diperlukan.
 */
function formatJumlah($jumlah, $satuan)
{
    $jumlah = floatval($jumlah);
    $satuan = strtolower($satuan);

    switch ($satuan) {
        case 'kg':
            return ($jumlah * 1000) . ' gram';
        case 'liter':
            return ($jumlah * 1000) . ' ml';
        case 'gram':
        case 'ml':
        case 'buah':
        case 'butir':
            return $jumlah . ' ' . $satuan;
        default:
            return $jumlah . ' ' . $satuan;
    }
}

?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Bahan Baku</h1>
    </div>

    <section class="section">
        <a href="tambah_bahan.php" class="btn btn-primary mb-3">+ Tambah Bahan Baru</a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($bahan) > 0): ?>
                        <?php $no = 1;
                        foreach ($bahan as $b): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($b['nama_bahan']) ?></td>
                                <td><?= htmlspecialchars($b['kategori']) ?></td>
                                <td><?= htmlspecialchars($b['satuan']) ?></td>
                                <td><?= formatJumlah($b['jumlah_bahan'], $b['satuan']) ?></td>
                                <td>
                                    <a href="edit_bahan.php?id=<?= $b['id_bahan'] ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $b['id_bahan'] ?>">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Hapus -->
                            <div class="modal fade" id="modalHapus<?= $b['id_bahan'] ?>" tabindex="-1" aria-labelledby="hapusModalLabel<?= $b['id_bahan'] ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="hapusModalLabel<?= $b['id_bahan'] ?>">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah Anda yakin ingin menghapus bahan "<strong><?= htmlspecialchars($b['nama_bahan']) ?></strong>"?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <a href="hapus_bahan.php?id=<?= $b['id_bahan'] ?>" class="btn btn-danger">Ya, Hapus</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data bahan baku.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="text-muted mt-3">
            <small><i class="bi bi-info-circle"></i> Stok bahan akan otomatis berkurang jika digunakan dalam resep/menu.</small>
        </p>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['status']) && isset($_GET['msg'])): ?>
    <script>
        Swal.fire({
            icon: '<?= ($_GET['status'] === 'success') ? 'success' : 'error' ?>',
            title: '<?= ($_GET['status'] === 'success') ? 'Berhasil' : 'Gagal' ?>',
            text: '<?= urldecode($_GET['msg']) ?>',
            showConfirmButton: false,
            timer: 1800
        });
    </script>
<?php endif; ?>