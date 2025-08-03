<?php
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
switch ($currentDir) {
    case 'menu':
    case 'bahanbaku':
    case 'kebutuhan': // <-- tambahkan ini
        $basePath = '../';
        break;
    default:
        $basePath = './';
}
?>
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link <?php echo ($activePage == 'dashboard') ? '' : 'collapsed'; ?>" href="<?php echo $basePath; ?>index.php">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-heading">Pages</li>
        <li class="nav-item">
            <a class="nav-link <?php echo ($activePage == 'daftarmenu') ? '' : 'collapsed'; ?>" href="<?php echo $basePath; ?>menu/menu.php">
                <i class="bi bi-list-ul"></i>
                <span>Daftar Menu</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo ($activePage == 'bahanbaku') ? '' : 'collapsed'; ?>" href="<?php echo $basePath; ?>bahanbaku/bahanbaku.php">
                <i class="bi bi-box-seam"></i>
                <span>Daftar Bahan Baku</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo ($activePage == 'kebutuhan') ? '' : 'collapsed'; ?>" href="<?php echo $basePath; ?>kebutuhan/cek_kebutuhan.php">
                <i class="bi bi-clipboard-data"></i>
                <span>Kebutuhan</span>
            </a>
        </li>
    </ul>
</aside>