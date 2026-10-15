<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "pendaftar";

    $koneksi = mysqli_connect($host, $user, $pass, $db);

    if (!$koneksi) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    $nama      = mysqli_real_escape_string($koneksi, $_POST['Nama']);
    $nik       = mysqli_real_escape_string($koneksi, $_POST['NIK']);
    $email     = mysqli_real_escape_string($koneksi, $_POST['Email']);
    $pekerjaan = mysqli_real_escape_string($koneksi, $_POST['Pekerjaan']);

    $namaFile   = $_FILES['Foto']['name'];
    $ukuranFile = $_FILES['Foto']['size'];
    $error      = $_FILES['Foto']['error'];
    $tmpName    = $_FILES['Foto']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih foto terlebih dahulu!');</script>";
    } else {
        $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensiGambar = explode('.', $namaFile);
        $ekstensiGambar = strtolower(end($ekstensiGambar));

        if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
            echo "<script>alert('Yang anda upload bukan file gambar!');</script>";
        } else {
            $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

            if (!is_dir('img')) {
                mkdir('img', true);
            }

            if (move_uploaded_file($tmpName, 'img/' . $namaFileBaru)) {
                $query = "INSERT INTO teknisi (nama, nik, email, pekerjaan, foto) VALUES ('$nama', '$nik', '$email', '$pekerjaan', '$namaFileBaru')";
                
                if (mysqli_query($koneksi, $query)) {
                    echo "<script>alert('Data teknisi berhasil ditambahkan!'); window.location.href='Kontak.php';</script>";
                } else {
                    echo "<script>alert('Gagal menyimpan ke database!');</script>";
                }
            }
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <title>Document</title>
</head>

<body data-bs-theme="dark">
  <nav class="navbar bg-dark border-bottom border-body">
    <div class="container-fluid pb-2 justify-content-center">
      <span class="navbar-brand mb-0 h1">Tambah Data Teknisi Support</span>
    </div>
  </nav>

  <div class="container mt-4">
    <form action="" method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width: 800px;">
      
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" id="inputNama" name="Nama" placeholder="Nama" / required>
            <label for="inputNama">Nama</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="number" class="form-control" id="inputNik" name="NIK" placeholder="NIK" / required>
            <label for="inputNik">NIK</label>
          </div>
        </div>
      </div>

      
      <div class="form-floating mb-3">
        <input type="email" class="form-control" id="inputEmail" name="Email" placeholder="name@example.com" required/>
        <label for="inputEmail">Email address</label>
      </div>

      
      <div class="form-floating mb-3">
        <select class="form-select" id="inputGroupSelect" name="Pekerjaan" required>
          <option selected value="">Choose...</option>
          <option value="Network">Network</option>
          <option value="Database">Data Base</option>
          <option value="Hardware">Hardware</option>
        </select>
        <label for="inputGroupSelect">Keahlian Khusus</label>
      </div>
      
      <div class="mb-3">
        <label for="formFile" class="form-label">Upload Foto Profile</label>
        <input class="form-control" type="file" id="potoProfile" name="Foto" accept="image/*" required>
      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>

    </form>
  </div>
</body>
</html>