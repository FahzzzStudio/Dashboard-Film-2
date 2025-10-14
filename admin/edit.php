<?php
require "../function/function.php";
include "../admin/sidebar.php";
include "../admin/navbar.php";

// ambil id film dari URL
$id = $_GET['id'];

// ambil data film sesuai id
$film = getFilmById($conn, $id);

// ambil semua genre untuk pilihan
$genres = getGenres($conn);

// ambil genre yang sudah dipilih film ini
$selectedGenres = getGenresByFilm($conn, $id);

if (isset($_POST['update'])) {
    if (editFilm($conn, $_POST, $_FILES, $id) > 0) {
        header("location: film.php");
        exit;
    } else {
        echo ("Gagal mengedit film");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Added top navbar for consistency -->
    <!-- <nav class="top-navbar">
        <div class="navbar-left">
            <h1>Edit Films</h1>
        </div>
        <div class="navbar-right">
            <div class="navbar-search">
                <input type="text" placeholder="Search films..." class="search-input">
            </div>
            <div class="navbar-profile">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-info">
                    <span class="profile-name">Admin</span>
                    <span class="profile-role">Administrator</span>
                </div>
            </div>
        </div>
    </nav> -->

    <div class="main-content">
        <!-- Enhanced header with breadcrumb and modern styling -->
        <!-- <div class="page-header">
            <div class="breadcrumb">
                <a href="home.php" class="breadcrumb-link">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <span class="breadcrumb-separator">/</span>
                <a href="film.php" class="breadcrumb-link">Films</a>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current">Edit Film</span>
            </div>
            
            <p class="page-subtitle">Update film information and details</p>
        </div> -->

        <!-- Wrapped form in modern card container -->
        <div class="form-container">
            <h2 class="page-title">
                <i class="fas fa-edit"></i>
                Edit Film
            </h2>
            <div class="form-card">
                <form action="" method="POST" enctype="multipart/form-data" class="edit-form">
                    <div class="form-grid">
                        <!-- Enhanced form fields with modern styling -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-film"></i>
                                Judul Film
                            </label>
                            <input type="text" name="judul" value="<?= $film['judul']; ?>" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user-tie"></i>
                                Sutradara
                            </label>
                            <input type="text" name="sutradara" value="<?= $film['sutradara']; ?>" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-clock"></i>
                                Durasi (menit)
                            </label>
                            <input type="number" name="durasi" value="<?= $film['durasi']; ?>" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tag"></i>
                                Status
                            </label>
                            <select name="status" class="form-select">
                                <option value="upcoming" <?= $film['status']=="upcoming" ? "selected" : "" ?>>Upcoming</option>
                                <option value="now_playing" <?= $film['status']=="now_playing" ? "selected" : "" ?>>Now Playing</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">
                            <i class="fas fa-align-left"></i>
                            Sinopsis
                        </label>
                        <textarea name="sinopsis" class="form-textarea" rows="4" required><?= $film['sinopsis']; ?></textarea>
                    </div>

                    <!-- Enhanced poster section with preview -->
                    <div class="form-group full-width">
                        <label class="form-label">
                            <i class="fas fa-image"></i>
                            Poster Film
                        </label>
                        <div class="poster-section">
                            <div class="current-poster">
                                <img src="../uploads/<?= $film['poster']; ?>" alt="Current Poster" class="poster-preview" width="120">
                                <div class="poster-info">
                                    <p class="poster-label">Current Poster</p>
                                    <p class="poster-filename"><?= $film['poster']; ?></p>
                                </div>
                            </div><br>
                            <div class="file-upload-wrapper">
                                <label for="poster" class="file-upload-label">
                                    <i class="fas fa-upload"></i>
                                    Choose New Poster
                                </label>
                                <!-- <p class="file-help">Leave empty to keep current poster</p> -->
                                <input type="file" name="poster" id="poster" class="file-input" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced genre selection with modern checkboxes -->
                    <div class="form-group full-width">
                        <label class="form-label">
                            <i class="fas fa-tags"></i>
                            Genre
                        </label>
                        <div class="checkbox-group">
                            <?php foreach ($genres as $g): ?>
                                <div class="checkbox-item">
                                    <input type="checkbox" name="genre[]" value="<?= $g['id_genre']; ?>"
                                        id="genre_<?= $g['id_genre']; ?>"
                                        class="checkbox-input"
                                        <?= in_array($g['id_genre'], $selectedGenres) ? "checked" : "" ?>>
                                    <label for="genre_<?= $g['id_genre']; ?>" class="checkbox-label">
                                        <?= $g['nama_genre']; ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Enhanced action buttons -->
                    <div class="form-actions">
                        <button type="submit" name="update" class="btn btn-primary">
                            <i class="fas fa-save"> </i> 
                            Update Film
                        </button>
                        <button class="btn btn-primary">
                            <a href="film.php" class="btn btn-primary" style="text-decoration: none; color: white;">
                                <i class="fas fa-times"></i>
                                Cancel
                            </a>
                        </button>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
