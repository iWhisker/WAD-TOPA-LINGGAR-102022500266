<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "pendaftar";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$query = "SELECT * FROM teknisi ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Kontak Internal</title>
</head>

<body>
 
    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Kontak Internal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar"
                aria-labelledby="offcanvasDarkNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Menu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Pendaftar.php">Tambah Data</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

   
    <header class="container" style="margin-top: 100px;">
        <h1 class="mb-3">Kontak Internal</h1>
        <div class="container main-content m-4">
            <input type="search" placeholder="Cari kontak...">
            <select>
                <option>Network</option>
                <option>Data Base</option>
                <option>Hardware</option>
            </select>
        </div>
    </header>

    
    <div class="container">
        <div class="Grid">
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) { 
            ?>
                    
                    <div class="item">
                       
                        <div class="profile">
                          
                            <div class="foto" style="background-image: url('img/<?php echo htmlspecialchars($row['foto']); ?>'); background-size: cover; background-position: center;"></div>
                        </div>
                        <div class="info">
                            <p><strong>Nama:</strong> <?php echo htmlspecialchars($row['nama']); ?></p>
                            <p><strong>NIK:</strong> <?php echo htmlspecialchars($row['nik']); ?></p>
                            <p><strong>Keahlian:</strong> <?php echo htmlspecialchars($row['pekerjaan']); ?></p>
                            <p><strong>Gmail:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                        </div>
                    </div>
            <?php 
                }
            } else {
                echo '<p>Belum ada data teknisi yang terdaftar.</p>';
            }
            ?>
        </div>
    </div>

</body>

</html>