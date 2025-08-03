<?php
include '../koneksi.php';
$activePage = 'daftarmenu';
$pageTitle = "Tambah Menu - Sistem Informasi Persediaan Bahan Baku";

include '../layouts/header.php';
include '../layouts/sidebar.php';

$success = '';
$error = '';

// Fungsi konversi satuan dasar
function konversi_satuan($jumlah, $dari, $ke)
{
    $konversi = [
        'kg'  => ['g' => 1000],
        'g'   => ['kg' => 0.001],
        'ltr' => ['ml' => 1000],
        'ml'  => ['ltr' => 0.001],
        'pcs' => ['pcs' => 1]
    ];

    $dari = strtolower($dari);
    $ke = strtolower($ke);

    if ($dari === $ke) return $jumlah;

    return isset($konversi[$dari][$ke]) ? $jumlah * $konversi[$dari][$ke] : $jumlah;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $harga = str_replace(['.', ','], ['', '.'], $_POST['harga']);

    $bahan_ids = $_POST['id_bahan'];
    $jumlahs = $_POST['jumlah'];
    $satuans = $_POST['satuan'];

    if ($nama_menu === '' || $harga === '') {
        $error = "Nama menu dan harga tidak boleh kosong!";
    } elseif (empty($bahan_ids) || empty($jumlahs)) {
        $error = "Minimal 1 bahan baku harus ditambahkan.";
    } else {
        $query = mysqli_query($koneksi, "INSERT INTO menu_header (nama_menu, harga) VALUES ('$nama_menu', '$harga')");
        if ($query) {
            $id_menu = mysqli_insert_id($koneksi);

            for ($i = 0; $i < count($bahan_ids); $i++) {
                $id_bahan = (int)$bahan_ids[$i];
                $jumlah_input = (float)$jumlahs[$i];
                $satuan_input = strtolower(trim($satuans[$i]));

                if ($id_bahan && $jumlah_input > 0 && $satuan_input !== '') {
                    // Simpan ke menu_detail
                    mysqli_query($koneksi, "INSERT INTO menu_detail (id_menu, id_bahan, jumlah_bahan, satuan) 
                        VALUES ($id_menu, $id_bahan, $jumlah_input, '$satuan_input')");

                    // Ambil data stok dan satuan asli dari bahan_baku
                    $bahan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT jumlah_bahan, satuan FROM bahan_baku WHERE id_bahan = $id_bahan"));
                    $stok_lama = (float)$bahan['jumlah_bahan'];
                    $satuan_asli = strtolower($bahan['satuan']);

                    // Konversi jumlah_input ke satuan asli untuk dikurangi dari stok
                    $jumlah_dikonversi = konversi_satuan($jumlah_input, $satuan_input, $satuan_asli);
                    $stok_baru = $stok_lama - $jumlah_dikonversi;

                    // Update stok di bahan_baku
                    mysqli_query($koneksi, "UPDATE bahan_baku SET jumlah_bahan = $stok_baru WHERE id_bahan = $id_bahan");
                }
            }

            $success = "Menu dan resep berhasil ditambahkan. Stok bahan baku juga diperbarui.";
        } else {
            $error = "Gagal menambahkan menu: " . mysqli_error($koneksi);
        }
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Tambah Menu</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="menu.php">Daftar Menu</a></li>
                <li class="breadcrumb-item active">Tambah Menu</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label for="nama_menu" class="form-label">Nama Menu</label>
                    <input type="text" name="nama_menu" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga (Rp)</label>
                    <input type="text" name="harga" class="form-control" required placeholder="Contoh: 15000">
                </div>

                <hr>
                <h5 class="mb-3">Resep (Bahan Baku)</h5>
                <div id="resep-container">
                    <div class="row mb-3 resep-item">
                        <div class="col-md-4">
                            <label>Bahan Baku</label>
                            <select name="id_bahan[]" class="form-control">
                                <option value="">-- Pilih Bahan --</option>
                                <?php
                                $bahanList = mysqli_query($koneksi, "SELECT id_bahan, nama_bahan FROM bahan_baku ORDER BY nama_bahan ASC");
                                while ($b = mysqli_fetch_assoc($bahanList)) {
                                    echo "<option value='{$b['id_bahan']}'>{$b['nama_bahan']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah[]" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label>Satuan</label>
                            <input type="text" name="satuan[]" class="form-control" placeholder="contoh: gram, ml, pcs">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-item">Hapus</button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-success mb-3" id="tambahResep">+ Tambah Bahan</button>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="menu.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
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
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = 'menu.php';
        });
    </script>
<?php elseif ($error): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= $error ?>',
            confirmButtonColor: '#d33'
        });
    </script>
<?php endif; ?>

<script>
    document.getElementById('tambahResep').addEventListener('click', function() {
        const container = document.getElementById('resep-container');
        const item = container.querySelector('.resep-item');
        const clone = item.cloneNode(true);

        clone.querySelectorAll('select, input').forEach(el => el.value = '');
        container.appendChild(clone);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            const container = document.getElementById('resep-container');
            if (container.querySelectorAll('.resep-item').length > 1) {
                e.target.closest('.resep-item').remove();
            }
        }
    });
</script>