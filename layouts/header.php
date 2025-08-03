<?php include_once __DIR__ . '/../koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= isset($pageTitle) ? $pageTitle : "Sistem Informasi Keuangan"; ?></title>

    <!-- Vendor CSS Files -->
    <link href="<?= $baseURL ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $baseURL ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $baseURL ?>/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="<?= $baseURL ?>/assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="<?= $baseURL ?>/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="<?= $baseURL ?>/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="<?= $baseURL ?>/assets/vendor/simple-datatables/style.css" rel="stylesheet">
    <link href="<?= $baseURL ?>/assets/css/style.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>


<body>

    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
            <a href="index.php" class="logo d-flex align-items-center">
                <span class="d-none d-lg-block">Warung Laksana</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div>
    </header>