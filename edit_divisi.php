<?php
include "helper/koneksi.php";
$divisi_id = $_POST['divisi_id'];
$query_tampil = "SELECT * FROM divisi WHERE divisi_id = '$divisi_id' ";
$tampil = mysqli_query($db, $query_tampil);
$data = mysqli_fetch_array($tampil);
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Data Divisi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link rel="icon" href="https://i.pinimg.com/736x/87/89/01/878901eaaef7e7f43d6e94b5e5b90565.jpg" type="image/ico" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/styles_tambah.css" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
  </script>
</head>

<body class="bg-light">
  <header class="bg-success text-white text-center py-4 mb-4">
    <div class="container">
      <h1 class="mb-0">Sistem Manajemen Data Perusahaan</h1>
      <small class="text-white-50">Edit Data Divisi</small>
    </div>
  </header>

  <main class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow border-0">
          <div class="card-body p-4 bg-success-subtle">
            <div class="mb-4">
              <h5 class="mb-0 text-success fw-bold">Form Edit Divisi</h5>
              <small class="text-muted">Lengkapi semua informasi divisi baru</small>
            </div>

            <form action="helper/update_divisi.php" method="POST">
              <input type="hidden" name="divisi_id" value="<?php echo $data['divisi_id']; ?>">
              <div class="form-floating mb-3">
                <input class="form-control" type="text" id="nama_divisi" placeholder="Masukan nama divisi" name="nama_divisi" value="<?php echo $data['nama_divisi']; ?>" required />
                <label for="nama_divisi">Nama Divisi</label>
              </div>

              <div class="form-floating mb-3">
                <input class="form-control" type="text" id="kode_divisi" placeholder="Masukan kode divisi" name="kode_divisi" value="<?php echo $data['kode_divisi']; ?>" required />
                <label for="kode_divisi">Kode Divisi</label>
              </div>

              <div class="form-floating mb-3">
                <input class="form-control" type="number" id="kepala_divisi_id" placeholder="Masukan kepala divisi id" name="kepala_divisi_id" value="<?php echo $data['kepala_divisi_id']; ?>" required />
                <label for="kepala_divisi_id">Kepala Divisi ID</label>
              </div>

              <div class="form-floating mb-3">
                <input class="form-control" type="text" id="lokasi" placeholder="Masukan lokasi divisi" name="lokasi" value="<?php echo $data['lokasi']; ?>" required />
                <label for="lokasi">Lokasi</label>
              </div>

              <div class="form-floating mb-3">
                <textarea class="form-control" id="deskripsi" style="height: 100px" placeholder="Masukan deskripsi divisi"
                  name="deskripsi" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
                <label for="deskripsi">Deskripsi</label>
              </div>

              <div class="mb-4">
                <label for="tanggal_dibentuk" class="form-label fw-semibold text-success">Tanggal Dibentuk</label>
                <input class="form-control" type="date" id="tanggal_dibentuk" name="tanggal_dibentuk" value="<?php echo $data['tanggal_dibentuk']; ?>" required />
              </div>

              <div class="d-flex gap-2">
                <a href="divisi.php" class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                  <i class="bi bi-check-lg me-1"></i> Simpan Data
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-success text-white text-center mt-5 py-4">
    <div class="container">
      <p class="mb-0">
        <i class="bi bi-c-circle me-1"></i>2025 Muhammad Andre Kurniawan. All rights reserved.
      </p>
      <small class="text-white-50">Sistem Manajemen Data Perusahaan</small>
    </div>
  </footer>
</body>

</html>