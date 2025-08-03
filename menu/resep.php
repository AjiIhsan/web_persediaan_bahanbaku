<?php
include '../koneksi.php';
$activePage = 'daftarmenu';
$pageTitle = "Lihat Resep Menu";

include '../layouts/header.php';
include '../layouts/sidebar.php';

$id_menu = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Validasi data menu
$menu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM menu_header WHERE id_menu = $id_menu"));
if (!$menu) {
    echo "<script>window.location='menu.php';</script>";
    exit;
}

// Ambil data resep dari menu_detail
$resep = mysqli_query($koneksi, "
    SELECT md.*, bb.nama_bahan, bb.satuan
    FROM menu_detail md
    JOIN bahan_baku bb ON md.id_bahan = bb.id_bahan
    WHERE md.id_menu = $id_menu
");

// Fungsi konversi satuan ke gram/ml jika perlu
function konversiSatuan($jumlah, $satuan)
{
    switch (strtolower($satuan)) {
        case 'kg':
            return [$jumlah * 1000, 'gram'];
        case 'g':
        case 'gram':
            return [$jumlah, 'gram'];
        case 'liter':
        case 'l':
            return [$jumlah * 1000, 'ml'];
        case 'ml':
            return [$jumlah, 'ml'];
        case 'pcs':
            return [$jumlah, 'pcs'];
        default:
            return [$jumlah, $satuan]; // Satuan tidak dikenali, tidak dikonversi
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Lihat Resep</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="menu.php">Daftar Menu</a></li>
                <li class="breadcrumb-item active">Resep: <?= htmlspecialchars($menu['nama_menu']) ?></li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">📋 Resep untuk Menu: <strong><?= htmlspecialchars($menu['nama_menu']) ?></strong></h5>

                <?php if (mysqli_num_rows($resep) > 0): ?>
                    <table class="table table-bordered mt-3">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Bahan</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($r = mysqli_fetch_assoc($resep)) :
                                list($jumlah_konversi, $satuan_konversi) = konversiSatuan($r['jumlah_bahan'], $r['satuan']);
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($r['nama_bahan']) ?></td>
                                    <td><?= number_format($jumlah_konversi, 2) . ' ' . htmlspecialchars($satuan_konversi) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning mt-3">Resep belum ditambahkan untuk menu ini.</div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="menu.php" class="btn btn-secondary">⬅ Kembali ke Menu</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>