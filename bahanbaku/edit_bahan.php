<?php
include '../koneksi.php';
$activePage = 'bahanbaku';
$pageTitle = "Edit Bahan Baku - Sistem Informasi";

include '../layouts/header.php';
include '../layouts/sidebar.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data bahan berdasarkan ID
$bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku WHERE id_bahan = $id");
$data = mysqli_fetch_assoc($bahan);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan');window.location='bahanbaku.php';</script>";
    exit;
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_bahan']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $jumlah = (float)$_POST['jumlah_bahan'];

    $update = mysqli_query($koneksi, "UPDATE bahan_baku SET 
        nama_bahan = '$nama',
        kategori = '$kategori',
        satuan = '$satuan',
        jumlah_bahan = $jumlah
        WHERE id_bahan = $id
    ");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui');window.location='bahanbaku.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Bahan Baku</h1>
    </div>

    <section class="section">
        <form method="POST">
            <div class="card">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="nama_bahan" class="form-label">Nama Bahan</label>
                        <input type="text" class="form-control" id="nama_bahan" name="nama_bahan" value="<?= htmlspecialchars($data['nama_bahan']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori" value="<?= htmlspecialchars($data['kategori']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="satuan" class="form-label">Satuan</label>
                        <input type="text" class="form-control" id="satuan" name="satuan" value="<?= htmlspecialchars($data['satuan']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_bahan" class="form-label">Jumlah Stok</label>
                        <input type="number" step="0.01" class="form-control" id="jumlah_bahan" name="jumlah_bahan" value="<?= $data['jumlah_bahan'] ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="bahanbaku.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>