<?php
include '../koneksi.php';
$activePage = 'menu';
$pageTitle = "Edit Menu - Sistem Informasi";

include '../layouts/header.php';
include '../layouts/sidebar.php';

$id_menu = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$success = '';
$error = '';

// Ambil data menu
$menu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM menu_header WHERE id_menu = $id_menu"));
if (!$menu) {
    echo "<script>
        Swal.fire({ icon: 'error', title: 'Menu tidak ditemukan' }).then(() => {
            window.location.href = 'menu.php';
        });
    </script>";
    exit;
}

// Ambil bahan-bahan yang sudah dipakai
$bahan_menu = mysqli_query($koneksi, "
    SELECT md.*, bb.nama_bahan, bb.satuan 
    FROM menu_detail md 
    JOIN bahan_baku bb ON md.id_bahan = bb.id_bahan 
    WHERE md.id_menu = $id_menu
");

// Ambil semua bahan yang belum digunakan dalam menu ini
$all_bahan = mysqli_query($koneksi, "
    SELECT * FROM bahan_baku 
    WHERE id_bahan NOT IN (
        SELECT id_bahan FROM menu_detail WHERE id_menu = $id_menu
    )
");

function konversiSatuan($jumlah, $dari, $ke)
{
    $dari = strtolower($dari);
    $ke = strtolower($ke);

    $konversi = [
        'kg' => ['gram' => 1000],
        'gram' => ['kg' => 1 / 1000],
        'liter' => ['ml' => 1000],
        'ml' => ['liter' => 1 / 1000],
    ];

    if ($dari === $ke) return $jumlah;
    if (isset($konversi[$dari][$ke])) {
        return $jumlah * $konversi[$dari][$ke];
    }

    return false; // tidak bisa dikonversi
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $harga = (int) $_POST['harga'];

    // Update menu
    mysqli_query($koneksi, "UPDATE menu_header SET nama_menu='$nama_menu', harga=$harga WHERE id_menu=$id_menu");

    // Update bahan yang sudah ada
    if (isset($_POST['id_bahan']) && isset($_POST['jumlah_bahan'])) {
        foreach ($_POST['id_bahan'] as $i => $id_bahan) {
            $jumlah = (float) $_POST['jumlah_bahan'][$i];
            mysqli_query($koneksi, "
                UPDATE menu_detail SET jumlah_bahan = $jumlah 
                WHERE id_menu = $id_menu AND id_bahan = $id_bahan
            ");
        }
    }

    // Tambah bahan baru jika ada
    if (!empty($_POST['bahan_baru']) && !empty($_POST['jumlah_baru']) && !empty($_POST['satuan_baru'])) {
        foreach ($_POST['bahan_baru'] as $i => $id_baru) {
            $jumlah_baru = (float) $_POST['jumlah_baru'][$i];
            $satuan_baru = strtolower(mysqli_real_escape_string($koneksi, $_POST['satuan_baru'][$i]));
            $id_baru = (int) $id_baru;

            if ($id_baru > 0 && $jumlah_baru > 0 && $satuan_baru !== '') {
                // Ambil satuan asli dari bahan baku
                $stokData = mysqli_query($koneksi, "SELECT jumlah_bahan, satuan FROM bahan_baku WHERE id_bahan = $id_baru");
                $stokRow = mysqli_fetch_assoc($stokData);
                if (!$stokRow) continue;

                $stok = (float)$stokRow['jumlah_bahan'];
                $satuan_asal = strtolower($stokRow['satuan']);

                // Konversi jumlah jika satuannya berbeda
                if ($satuan_asal !== $satuan_baru) {
                    $jumlah_konversi = konversiSatuan($jumlah_baru, $satuan_baru, $satuan_asal);
                    if ($jumlah_konversi === false) {
                        $error .= "Konversi dari $satuan_baru ke $satuan_asal tidak didukung.<br>";
                        continue;
                    }
                } else {
                    $jumlah_konversi = $jumlah_baru;
                }

                // Cek stok dan simpan jika cukup
                if ($stok >= $jumlah_konversi) {
                    mysqli_query($koneksi, "UPDATE bahan_baku SET jumlah_bahan = jumlah_bahan - $jumlah_konversi WHERE id_bahan = $id_baru");
                    mysqli_query($koneksi, "
                        INSERT INTO menu_detail (id_menu, id_bahan, jumlah_bahan, satuan) 
                        VALUES ($id_menu, $id_baru, $jumlah_baru, '$satuan_baru')
                    ");
                } else {
                    $error .= "Stok bahan (ID: $id_baru) tidak mencukupi. Tersedia: $stok $satuan_asal, Dibutuhkan: $jumlah_konversi $satuan_asal<br>";
                }
            }
        }
    }

    if (!$error) {
        $success = "Menu berhasil diperbarui.";
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Menu</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="menu.php">Menu</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">📝 Form Edit Menu</h5>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="nama_menu" class="form-label">Nama Menu</label>
                        <input type="text" class="form-control" id="nama_menu" name="nama_menu" value="<?= htmlspecialchars($menu['nama_menu']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="<?= (int)$menu['harga'] ?>" required>
                    </div>

                    <h6 class="fw-bold mt-4 mb-2">🧂 Komposisi Bahan</h6>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Bahan</th>
                                <th>Satuan</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php mysqli_data_seek($bahan_menu, 0);
                            while ($row = mysqli_fetch_assoc($bahan_menu)): ?>
                                <tr>
                                    <td><?= $row['nama_bahan'] ?></td>
                                    <td><?= $row['satuan'] ?></td>
                                    <td>
                                        <input type="hidden" name="id_bahan[]" value="<?= $row['id_bahan'] ?>">
                                        <input type="number" step="0.01" name="jumlah_bahan[]" class="form-control" value="<?= $row['jumlah_bahan'] ?>" required>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <h6 class="fw-bold mt-4 mb-2">➕ Tambah Bahan Baru</h6>
                    <div id="bahanBaruWrapper">
                        <div class="row mb-2 bahanBaruRow">
                            <div class="col-md-4">
                                <select name="bahan_baru[]" class="form-select">
                                    <option value="">Pilih Bahan</option>
                                    <?php mysqli_data_seek($all_bahan, 0);
                                    while ($bahan = mysqli_fetch_assoc($all_bahan)): ?>
                                        <option value="<?= $bahan['id_bahan'] ?>"><?= $bahan['nama_bahan'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.01" name="jumlah_baru[]" class="form-control" placeholder="Jumlah">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="satuan_baru[]" class="form-control" placeholder="Satuan">
                            </div>

                            <div class="col-md-2">
                                <button type="button" class="btn btn-sm btn-danger removeRow">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addBahanBaru">+ Tambah Baris</button>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="menu.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>

<?php if ($success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= $success ?>',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            window.location.href = 'menu.php';
        });
    </script>
<?php endif; ?>

<script>
    document.getElementById('addBahanBaru').addEventListener('click', function() {
        const wrapper = document.getElementById('bahanBaruWrapper');
        const row = document.querySelector('.bahanBaruRow').cloneNode(true);
        row.querySelectorAll('select, input').forEach(el => el.value = '');
        wrapper.appendChild(row);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('removeRow')) {
            const rows = document.querySelectorAll('.bahanBaruRow');
            if (rows.length > 1) {
                e.target.closest('.bahanBaruRow').remove();
            }
        }
    });
</script>