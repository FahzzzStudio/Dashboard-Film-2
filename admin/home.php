<?php
require "../function/function.php";
include "../admin/sidebar.php";
include "../admin/navbar.php";

$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$genre  = isset($_GET['genre']) ? $_GET['genre'] : '';

$films = getFilmFilter($conn, $search, $status, $genre);
$genres = getGenres($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Dashboard - Overview</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main-content">
        <!-- Enhanced page header -->
        <div class="page-header">
            <h1>🎬 Movie Collection</h1>
            <p class="page-subtitle">Discover and manage your favorite films</p>
        </div>

        <!-- Enhanced filter section with modern styling -->
        <form class="filter" method="get">
            <div>
                <label for="search" style="display: block; margin-bottom: 4px; font-size: 12px; color: #94a3b8;">Search Title</label>
                <input type="text" name="search" id="search" placeholder="Search movie titles..." value="<?= htmlspecialchars($search) ?>">
            </div>

            <div>
                <label for="status" style="display: block; margin-bottom: 4px; font-size: 12px; color: #94a3b8;">Status</label>
                <select name="status" id="status">
                    <option value="">All Status</option>
                    <option value="upcoming" <?= $status=='upcoming'?'selected':''; ?>>Upcoming</option>
                    <option value="now_playing" <?= $status=='now_playing'?'selected':''; ?>>Now Playing</option>
                </select>
            </div>

            <div>
                <label for="genre" style="display: block; margin-bottom: 4px; font-size: 12px; color: #94a3b8;">Genre</label>
                <select name="genre" id="genre">
                    <option value="">All Genres</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= $g['id_genre'] ?>" <?= $genre==$g['id_genre']?'selected':''; ?>>
                        <?= $g['nama_genre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit">Search</button>
        </form>

        <!-- Modern card grid layout -->
        <div class="container">
            <?php foreach ($films as $f): ?>
            <div class="card">
                <img src="../uploads/<?= $f['poster'] ?>" alt="<?= $f['judul'] ?>" onerror="this.src='https://via.placeholder.com/280x200/1e293b/94a3b8?text=No+Image'">
                <div class="card-content">
                    <h3><?= $f['judul'] ?></h3>
                    <p><b>Status:</b> <?= ucfirst(str_replace('_', ' ', $f['status'])) ?></p>
                    <p><b>Duration:</b> <?= $f['durasi'] ?> minutes</p>
                    <p><b>Genre:</b> <?= $f['genres'] ?></p>
                    <p><b>Sinopsis:</b> <?= strlen($f['sinopsis']) > 100 ? substr($f['sinopsis'],0,100) . '...' : $f['sinopsis']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($films)): ?>
        <!-- Empty state message -->
        <div style="text-align: center; padding: 60px 20px; color: #94a3b8;">
            <h3 style="color: #e2e8f0; margin-bottom: 12px;">No movies found</h3>
            <p>Try adjusting your search filters or add some movies to get started.</p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
