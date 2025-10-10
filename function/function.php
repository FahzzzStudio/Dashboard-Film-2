<?php
$conn = mysqli_connect("localhost", "root", "", "db_film");

// Tampil Film
function film($conn) {
    $query = "SELECT f.*, GROUP_CONCAT(g.nama_genre SEPARATOR ', ') as genres FROM film f
    LEFT JOIN film_genre fg ON f.id_film = fg.id_film
    LEFT JOIN genre g ON fg.id_genre = g.id_genre
    GROUP BY f.id_film DESC";
    
    $result = mysqli_query($conn, $query);

    $films = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $films[] = $row;
    }
    return $films;
}

// Tampil Genre
function getGenres($conn) {
    $query = "SELECT * FROM genre";
    $result = mysqli_query($conn, $query);
    $genres = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $genres[] = $row;
    }
    return $genres;
}

// Tambah Film
function tambahfilm($conn, $data) {
    $judul = htmlspecialchars($data['judul']);
    $sutradara = htmlspecialchars($data['sutradara']);
    $durasi = htmlspecialchars($data['durasi']);
    $sinopsis = htmlspecialchars($data['sinopsis']);
    $status = htmlspecialchars($data['status']);
    $poster = $_FILES['poster']['name'];
    $tmp = $_FILES['poster']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/" . $poster);

    $query = "INSERT INTO film (judul, sutradara, durasi, poster, sinopsis, status)
                VALUES ('$judul', '$sutradara', '$durasi', '$poster', '$sinopsis', '$status')";
    mysqli_query($conn, $query);

    $id_film = mysqli_insert_id($conn);

    foreach ($data['genre'] as $id_genre) {
        
        mysqli_query($conn, "INSERT INTO film_genre (id_film, id_genre) VALUES ('$id_film', '$id_genre')");
    }

    return mysqli_affected_rows($conn);
}

// Hapus Film
function hapusfilm($conn, $id) {
    $query = "DELETE FROM film WHERE id_film=$id";
    return mysqli_query($conn, $query);
}

// ====== Edit Film ======
// ambil film by id
function getFilmById($conn, $id) {
    $query = "SELECT * FROM film WHERE id_film = $id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// ambil genre yang sudah dipilih film
function getGenresByFilm($conn, $id) {
    $genres = [];
    $result = mysqli_query($conn, "SELECT id_genre FROM film_genre WHERE id_film = $id");
    while ($row = mysqli_fetch_assoc($result)) {
        $genres[] = $row['id_genre'];
    }
    return $genres;
}

// update film
function editFilm($conn, $data, $file, $id) {
    $id = (int)$id;
    $judul = htmlspecialchars($data['judul']);
    $sutradara = htmlspecialchars($data['sutradara']);
    $durasi = htmlspecialchars($data['durasi']);
    $sinopsis = htmlspecialchars($data['sinopsis']);
    $status = htmlspecialchars($data['status']);
    
    // cek poster baru
    if ($file['poster']['name'] != '') {
        $poster = $file['poster']['name'];
        $tmp = $file['poster']['tmp_name'];
        move_uploaded_file($tmp, "../uploads/" . $poster);
    } else {
        // kalau tidak ganti, tetap pakai yang lama
        $posterRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poster FROM film WHERE id_film=$id"));
        $poster = $posterRow['poster'];
    }

    // update tabel film
    $query = "UPDATE film SET 
                judul='$judul',
                sutradara='$sutradara',
                durasi='$durasi',
                sinopsis='$sinopsis',
                status='$status',
                poster='$poster'
            WHERE id_film=$id";
    mysqli_query($conn, $query);

    // update relasi genre
    mysqli_query($conn, "DELETE FROM film_genre WHERE id_film=$id");
    foreach ($data['genre'] as $id_genre) {
        mysqli_query($conn, "INSERT INTO film_genre (id_film, id_genre) VALUES ($id, $id_genre)");
    }

    return mysqli_affected_rows($conn);
}

// Search & Filter
function getFilmFilter($conn, $search='', $status='', $genre='') {
    $query = "SELECT f.*, GROUP_CONCAT(g.nama_genre SEPARATOR ', ') as genres
            FROM film f
            LEFT JOIN film_genre fg ON f.id_film = fg.id_film
            LEFT JOIN genre g ON fg.id_genre = g.id_genre
            WHERE 1=1";

    if ($search != '') {
        $search = mysqli_real_escape_string($conn, $search);
        $query .= " AND f.judul LIKE '%$search%'";
    }

    if ($status != '') {
        $status = mysqli_real_escape_string($conn, $status);
        $query .= " AND f.status='$status'";
    }

    if ($genre != '') {
        $genre = (int)$genre;
        $query .= " AND f.id_film IN (
                    SELECT id_film FROM film_genre WHERE id_genre=$genre
        )";
    }

    $query .= " GROUP BY f.id_film";

    $result = mysqli_query($conn, $query);
    $films = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $films[] = $row;
    }
    return $films;
}

function register($conn, $data) {
    $username = strtolower(stripslashes($data['username']));
    $password = mysqli_real_escape_string($conn, $data['password']);
    $password2 = mysqli_real_escape_string($conn, $data['password2']);

    // cek username sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM user WHERE username='$username'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>
                alert('Username sudah terdaftar!')
            </script>";
        return false;
    }

    // cek konfirmasi password
    if ($password !== $password2) {
        echo "<script>
                alert('Konfirmasi password tidak sesuai!');
            </script>";
        return false;
    }

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // tambahkan user baru ke database
    mysqli_query($conn, "INSERT INTO user (username, password) VALUES ('$username', '$password')");

    return mysqli_affected_rows($conn);
}

function login($conn, $data) {
    $username = htmlspecialchars($data['username']);
    $password = htmlspecialchars($data['password']);

    // cek username
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    if (mysqli_num_rows($result) === 1) {
        // cek password
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            // set session
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            return true;
        }
    }

    return false;
}
?>