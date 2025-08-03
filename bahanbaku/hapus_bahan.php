<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id_bahan = intval($_GET['id']);

    // Cek apakah bahan baku ada
    $cek_bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku WHERE id_bahan = $id_bahan");
    if (mysqli_num_rows($cek_bahan) === 0) {
        header("Location: bahanbaku.php?status=error&msg=Bahan Baku tidak ditemukan");
        exit;
    }

    // Hapus relasi dari menu_detail dulu jika ada
    mysqli_query($koneksi, "DELETE FROM menu_detail WHERE id_bahan = $id_bahan");

    // Hapus dari tabel bahan_baku
    $hapus = mysqli_query($koneksi, "DELETE FROM bahan_baku WHERE id_bahan = $id_bahan");

    if ($hapus) {
        header("Location: bahanbaku.php?status=success&msg=Bahan Baku berhasil dihapus");
        exit;
    } else {
        header("Location: bahanbaku.php?status=error&msg=Gagal menghapus Bahan Baku");
        exit;
    }
} else {
    header("Location: bahanbaku.php?status=error&msg=ID tidak valid");
    exit;
}
