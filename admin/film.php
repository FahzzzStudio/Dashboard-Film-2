<?php
require "../function/function.php";
include "../admin/sidebar.php";
include "../admin/navbar.php";

if (isset($_POST['tambah'])) {
    if (tambahfilm($conn, $_POST) > 0) {
        header("location: film.php");
    } else {
        echo ("Gagal menambah film");
    }
    exit;
}

if (isset($_GET['hapus'])) {
    hapusfilm($conn, $_GET['hapus']);
    header("Location: film.php");
    exit;
}

$genres = getGenres($conn);
$films = film($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Dashboard - Manage Films</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Added top navbar
    <div class="top-navbar">
        <div class="navbar-left">
            <h1>Manage Films</h1>
        </div>
        <div class="navbar-right">
            <div class="navbar-search">
                <input type="text" placeholder="Search films...">
            </div>
            <div class="navbar-profile">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-info">
                    <div class="profile-name">Admin</div>
                    <div class="profile-role">Administrator</div>
                </div>
            </div>
        </div>
    </div> -->
    

    <div class="main-content">
        <div class="page-header">
            <h1>🎬 Manage Films</h1>
            <p class="page-subtitle">Discover and manage your favorite films</p>
        </div>
        <!-- Enhanced form container -->
        <div class="form-container">
            <h2><i class="fas fa-edit"></i> 
                Add New Film
            </h2>
            <form action="" method="post" enctype="multipart/form-data">
                <label for="judul">
                    <i class="fas fa-film"></i>    
                    Judul Film</label>
                <input type="text" name="judul" id="judul" placeholder="Enter film title" required>

                <label for="sutradara">
                    <i class="fas fa-user-tie"></i>
                    Sutradara</label>
                <input type="text" name="sutradara" id="sutradara" placeholder="Enter director name" required>

                <label for="durasi">
                    <i class="fas fa-clock"></i>
                    Durasi (Menit)
                </label>
                <input type="number" name="durasi" id="durasi" placeholder="Duration in minutes" required>

                <label for="poster">
                    <i class="fas fa-image"></i>
                    Poster Image
                </label>
                <input type="file" name="poster" id="poster" accept="image/*" required>

                <label for="sinopsis">
                    <i class="fas fa-align-left"></i>
                    Synopsis
                </label>
                <textarea name="sinopsis" id="sinopsis" placeholder="Enter film synopsis"></textarea>

                <label for="status">
                    <i class="fas fa-tag"></i>
                    Status</label>
                <select name="status" id="status">
                    <option value="upcoming">Upcoming</option>
                    <option value="now_playing">Now Playing</option>
                </select>

                <label>
                    <i class="fas fa-tags"></i>
                    Genres</label>
                <div class="checkbox-group">
                    <?php foreach ($genres as $g): ?>
                    <div class="checkbox-item">
                        <input type="checkbox" name="genre[]" value="<?= $g['id_genre'] ?>" id="genre_<?= $g['id_genre'] ?>">
                        <label for="genre_<?= $g['id_genre'] ?>"><?= $g['nama_genre'] ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>

                <button type="submit" name="tambah">
                    <i class="fas fa-save"></i>
                    Add Film</button>
            </form>
        </div>

        <!-- Enhanced table container -->
        <div class="table-container">
            <h2>Film List</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Director</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Genre</th>
                        <th>Poster</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($films as $f):?>
                    <tr>
                        <td><?= $f['id_film'] ?></td>
                        <td style="color: #e2e8f0; font-weight: 500;"><?= $f['judul'] ?></td>
                        <td><?= $f['sutradara'] ?></td>
                        <td><?= $f['durasi'] ?> min</td>
                        <td>
                            <span style="background: <?= $f['status'] == 'now_playing' ? 'rgba(34, 197, 94, 0.2)' : 'rgba(59, 130, 246, 0.2)' ?>; 
                                        color: <?= $f['status'] == 'now_playing' ? '#22c55e' : '#3b82f6' ?>; 
                                        padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 500;">
                                <?= ucfirst(str_replace('_', ' ', $f['status'])) ?>
                            </span>
                        </td>
                        <td><?= $f['genres'] ?></td>
                        <td>
                            <img src="../uploads/<?= $f['poster'] ?>" width="60" height="80" 
                                style="border-radius: 8px; object-fit: cover;" 
                                onerror="this.src='https://via.placeholder.com/60x80/1e293b/94a3b8?text=No+Image'" alt="">
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit.php?id=<?= $f['id_film']; ?>">Edit</a>
                                <a href="?hapus=<?= $f['id_film']; ?>" onclick="return confirm('Are you sure you want to delete this film?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
