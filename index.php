<?php
include 'koneksi.php';
$activePage = 'dashboard';
$pageTitle = "Dashboard - Sistem Informasi Persediaan Bahan Baku";

// Ambil jumlah total menu
$resultMenu = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM menu_header");
$rowMenu = mysqli_fetch_assoc($resultMenu);
$totalMenu = $rowMenu['total'];

// Ambil jumlah total bahan baku
$resultBahan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM bahan_baku");
$rowBahan = mysqli_fetch_assoc($resultBahan);
$totalBahan = $rowBahan['total'];

// Ambil total kebutuhan bahan baku (jumlah semua entri menu_detail)
$resultKebutuhan = mysqli_query($koneksi, "SELECT SUM(jumlah_bahan) as total FROM menu_detail");
$rowKebutuhan = mysqli_fetch_assoc($resultKebutuhan);
$totalKebutuhan = $rowKebutuhan['total'] ?? 0;

include 'layouts/header.php';
include 'layouts/sidebar.php';
?>

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <!-- Kotak Statistik -->
            <div class="col-md-6 col-lg-3">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Menu</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-list-ul fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6><?= $totalMenu ?></h6>
                                <span class="text-muted small">Menu tersedia</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Bahan Baku</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6><?= $totalBahan ?></h6>
                                <span class="text-muted small">Jenis bahan baku</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Kebutuhan</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle bg-warning text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-clipboard-data fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6><?= $totalKebutuhan ?></h6>
                                <span class="text-muted small">Total kebutuhan bahan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>

<?php include 'layouts/footer.php'; ?>