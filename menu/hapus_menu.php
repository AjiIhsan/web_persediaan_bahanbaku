<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id_menu = intval($_GET['id']);

    $cek = mysqli_query($koneksi, "SELECT * FROM menu_header WHERE id_menu = $id_menu");
    if (mysqli_num_rows($cek) > 0) {
        $hapus = mysqli_query($koneksi, "DELETE FROM menu_header WHERE id_menu = $id_menu");

        if ($hapus) {
            header("Location: menu.php?status=success&msg=Menu berhasil dihapus");
            exit;
        } else {
            header("Location: menu.php?status=error&msg=Gagal menghapus menu");
            exit;
        }
    } else {
        header("Location: menu.php?status=error&msg=Data tidak ditemukan");
        exit;
    }
} else {
    header("Location: menu.php?status=error&msg=ID tidak valid");
    exit;
}
