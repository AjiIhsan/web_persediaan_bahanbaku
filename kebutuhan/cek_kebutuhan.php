<?php
include '../koneksi.php';
$activePage = 'kebutuhan';
$pageTitle = "Kebutuhan - Sistem Informasi";

include '../layouts/header.php';
include '../layouts/sidebar.php';

// Ambil semua menu untuk dropdown
$menu_query = mysqli_query($koneksi, "SELECT * FROM menu_header ORDER BY nama_menu ASC");

$hasil = [];
$peringatan = [];

function konversiSatuan($jumlah, $dari, $ke)
{
    $konversi = [
        'kg' => ['gram' => 1000],
        'gram' => ['kg' => 0.001],
        'liter' => ['ml' => 1000],
        'ml' => ['liter' => 0.001]
    ];

    if ($dari === $ke || $jumlah == 0) return $jumlah;

    return isset($konversi[$dari][$ke]) ? $jumlah * $konversi[$dari][$ke] : $jumlah;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_menu = intval($_POST['id_menu']);
    $jumlah_pesanan = intval($_POST['jumlah_pesanan']);

    $query = mysqli_query($koneksi, "
        SELECT 
            md.id_bahan,
            b.nama_bahan,
            b.satuan AS satuan_stok,
            b.jumlah_bahan AS stok_bahan,
            md.jumlah_bahan AS kebutuhan_per_porsi,
            md.satuan AS satuan_kebutuhan
        FROM menu_detail md
        JOIN bahan_baku b ON md.id_bahan = b.id_bahan
        WHERE md.id_menu = $id_menu
    ");

    while ($row = mysqli_fetch_assoc($query)) {
        $total_kebutuhan = $row['kebutuhan_per_porsi'] * $jumlah_pesanan;
        $stok_dalam_satuan_kebutuhan = konversiSatuan($row['stok_bahan'], $row['satuan_stok'], $row['satuan_kebutuhan']);
        $kurang = $total_kebutuhan - $stok_dalam_satuan_kebutuhan;

        $hasil[] = [
            'nama_bahan' => $row['nama_bahan'],
            'dibutuhkan' => $total_kebutuhan,
            'tersedia'   => $stok_dalam_satuan_kebutuhan,
            'satuan'     => $row['satuan_kebutuhan'],
            'kurang'     => $kurang > 0 ? $kurang : 0,
        ];

        if ($kurang > 0) {
            $peringatan[] = "❗ <strong>{$row['nama_bahan']}</strong> kurang <strong>{$kurang} {$row['satuan_kebutuhan']}</strong>";
        }
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><i class="bi bi-box2-heart-fill"></i> Cek Kebutuhan Bahan Baku</h1>
    </div>

    <section class="section">
        <div class="row">
            <div class="col">

                <!-- Card Input -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-receipt"></i> Formulir Cek Kebutuhan</h5>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="id_menu" class="form-label">Pilih Menu</label>
                                <select name="id_menu" id="id_menu" class="form-select" required>
                                    <option value="">-- Pilih Menu --</option>
                                    <?php while ($menu = mysqli_fetch_assoc($menu_query)) : ?>
                                        <option value="<?= $menu['id_menu'] ?>" <?= isset($_POST['id_menu']) && $_POST['id_menu'] == $menu['id_menu'] ? 'selected' : '' ?>>
                                            <?= $menu['nama_menu'] ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="jumlah_pesanan" class="form-label">Jumlah Pesanan</label>
                                <input type="number" name="jumlah_pesanan" id="jumlah_pesanan" class="form-control" min="1" value="<?= $_POST['jumlah_pesanan'] ?? '' ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-calculator-fill"></i> Hitung Kebutuhan</button>
                        </form>
                    </div>
                </div>

                <!-- Hasil Perhitungan -->
                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
                    <?php if (empty($hasil)) : ?>
                        <div class="alert alert-warning mt-3">
                            ⚠️ Menu ini belum memiliki bahan baku.
                        </div>
                    <?php else : ?>
                        <div class="card shadow-sm mt-4">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-clipboard-check"></i> Hasil Perhitungan</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped align-middle">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Nama Bahan</th>
                                                <th>Dibutuhkan</th>
                                                <th>Tersedia</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($hasil as $row) : ?>
                                                <tr>
                                                    <td><?= $row['nama_bahan'] ?></td>
                                                    <td><?= number_format($row['dibutuhkan'], 2) . ' ' . $row['satuan'] ?></td>
                                                    <td><?= number_format($row['tersedia'], 2) . ' ' . $row['satuan'] ?></td>
                                                    <td>
                                                        <?php if ($row['kurang'] > 0) : ?>
                                                            <span class="badge bg-danger">❌ Kurang <?= number_format($row['kurang'], 2) . ' ' . $row['satuan'] ?></span>
                                                        <?php else : ?>
                                                            <span class="badge bg-success">✅ Cukup</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php if (!empty($peringatan)) : ?>
                                    <div class="alert alert-warning mt-3">
                                        <strong><i class="bi bi-exclamation-triangle-fill"></i> Peringatan:</strong><br>
                                        <?php foreach ($peringatan as $warn) : ?>
                                            <div><?= $warn ?></div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

            </div>
        </div>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>