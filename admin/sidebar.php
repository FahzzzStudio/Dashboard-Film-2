<!-- <link rel="stylesheet" href="../assets/style.css"> -->
<link rel="stylesheet" href="../assets/style.css?v=<?= time(); ?>">

<div class="sidebar">
    <div class="sidebar-header">
        <h2>Movie Indo</h2>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../admin/home.php" class="<?= basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : '' ?>">Overview</a></li>
        <li><a href="../admin/film.php" class="<?= basename($_SERVER['PHP_SELF']) == 'film.php' ? 'active' : '' ?>">Manage Films</a></li>
        <li><a href="#genre.php">Manage Genres</a></li>
        <li><a href="#user.php">Manage Users</a></li>
        <li><a href="../admin/login.php">Logout</a></li>
    </ul>
    <div class="sidebar-footer">
        <p>Logged in as <br><b>Administrator</b></p>
        <p style="margin-top: 8px; font-size: 11px; opacity: 0.7;">v2.0.1</p>
    </div>
</div>
