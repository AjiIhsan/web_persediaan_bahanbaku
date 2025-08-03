<?php
include '../koneksi.php';
$activePage = 'bahan';
$pageTitle = "Tambah Bahan Baku";

include '../layouts/header.php';
include '../layouts/sidebar.php';

// Proses tambah bahan
if (isset($_POST['simpan'])) {
    $nama_bahan = mysqli_real_escape_string($koneksi, $_POST['nama_bahan']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $jumlah = (int)$_POST['jumlah'];

    // Cek apakah bahan sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM bahan_baku WHERE nama_bahan = '$nama_bahan' AND satuan = '$satuan'");
    if (mysqli_num_rows($cek) > 0) {
        // Update jumlah
        mysqli_query($koneksi, "UPDATE bahan_baku SET jumlah_bahan = jumlah_bahan + $jumlah WHERE nama_bahan = '$nama_bahan' AND satuan = '$satuan'");
    } else {
        // Tambah bahan baru
        mysqli_query($koneksi, "INSERT INTO bahan_baku (nama_bahan, kategori, satuan, jumlah_bahan) VALUES ('$nama_bahan', '$kategori', '$satuan', $jumlah)");
    }

    echo "<script>alert('Bahan berhasil ditambahkan!'); window.location='bahanbaku.php';</script>";
    exit;
}
?>

<main class="main" id="main">
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Bahan Baku</h5>
            </div>
            <div class="card-body">
                <form method="post" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_bahan" class="form-label">Nama Bahan</label>
                            <input type="text" name="nama_bahan" id="nama_bahan" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input type="text" name="kategori" id="kategori" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="satuan" class="form-label">Satuan</label>
                            <input type="text" name="satuan" id="satuan" class="form-control" placeholder="Contoh: gram, liter, pcs" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" required min="1">
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="bahanbaku.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" name="simpan" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../layouts/footer.php'; ?>