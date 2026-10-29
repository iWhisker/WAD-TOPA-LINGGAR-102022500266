<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Edit Kontak - Kontak Internal</title>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="Kontak.html">Kontak Internal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Menu Navigasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item">
                            <a class="nav-link" href="Kontak.html">Daftar Kontak</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <div class="container main-content mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm border-0 mt-3 mb-5">
                    <div class="card-header bg-dark text-white p-3">
                        <h4 class="m-0 fs-5">Edit Data Kontak</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="Kontak.html" method="POST">
                            <div class="text-center mb-4">
                                <div class="profile-preview mx-auto mb-2">
                                    <div class="foto-edit"></div>
                                </div>
                                <label for="fotoInput" class="form-label btn btn-sm btn-outline-secondary">
                                    Ubah Foto
                                </label>
                                <input type="file" id="fotoInput" class="d-none" accept="image/*">
                            </div>

                            <!-- Form Inputs -->
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama"  required>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label fw-semibold">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat">Jl. Telekomunikasi No. 1</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="keahlian" class="form-label fw-semibold">Keahlian / Kategori</label>
                                <select class="form-select" id="keahlian" name="keahlian">
                                    <option value="Network">Network</option>
                                    <option value="Database" selected>Database</option>
                                    <option value="Hardware">Hardware</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="gmail" class="form-label fw-semibold">Email (Gmail)</label>
                                <input type="email" class="form-control" id="gmail" name="gmail" placeholder="contoh@gmail.com" required>
                            </div>

                            <div class="mb-4">
                                <label for="kontak" class="form-label fw-semibold">Nomor Kontak / HP</label>
                                <input type="tel" class="form-control" id="kontak" name="kontak" placeholder="08xxxxxxxxxx" >
                            </div>

                            
                            <div class="d-flex gap-2 justify-content-end pt-2">
                                <a href="Kontak.html" class="btn btn-secondary px-4">Batal</a>
                                <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>