<!-- <link rel="stylesheet" href="../assets/style.css"> -->
<link rel="stylesheet" href="../assets/style.css?v=<?= time(); ?>">

<div class="sidebar">
    <div class="sidebar-header">
        <h2>Movie Indo</h2>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../admin/home.php" class="<?= basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : '' ?>">Beranda</a></li>
        <li><a href="../admin/film.php" class="<?= basename($_SERVER['PHP_SELF']) == 'film.php' ? 'active' : '' ?>">Kelola Film</a></li>
        <li><a href="#genre.php">Kelola Genre</a></li>
        <!-- <li><a href="#user.php">Kelola Pengguna</a></li> -->
        <li><a href="#admin.php">Kelola Admin</a></li>
        <li><a href="../admin/login.php">Logout</a></li>
    </ul>
    <!-- <div class="sidebar-footer">
        <p>Logged in as <br><b>Administrator</b></p>
        <p style="margin-top: 8px; font-size: 11px; opacity: 0.7;">v2.0.1</p>
    </div> -->
</div>
