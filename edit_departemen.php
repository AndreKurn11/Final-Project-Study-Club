<?php
include "helper/koneksi.php";
$departemen_id = $_POST['departemen_id'];
$query_tampil = "SELECT * FROM departemen WHERE departemen_id = '$departemen_id' ";
$tampil = mysqli_query($db, $query_tampil);
$data = mysqli_fetch_array($tampil);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Data Departemen</title>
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
      <small class="text-white-50">Edit Data Departemen</small>
    </div>
  </header>

  <main class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow border-0">
          <div class="card-body p-4 bg-success-subtle">
            <div class="mb-4">
              <h5 class="mb-0 text-success fw-bold">Form Edit Departemen</h5>
              <small class="text-muted">Lengkapi semua informasi departemen baru</small>
            </div>

            <form action="helper/update_departemen.php" method="POST">
              <input type="hidden" name="departemen_id" value="<?php echo $data['departemen_id']; ?>">
              <div class="form-floating mb-3">
                <input class="form-control" type="text" id="nama_departemen" placeholder="Masukan nama departemen" name="nama_departemen" value="<?php echo $data['nama_departemen']; ?>" required />
                <label for="nama_departemen">Nama Departemen</label>
              </div>

              <div class="form-floating mb-3">
                <input class="form-control" type="text" id="kode_departemen" placeholder="Masukan kode departemen" name="kode_departemen" value="<?php echo $data['kode_departemen']; ?>" required />
                <label for="kode_departemen">Kode Departemen</label>
              </div>

              <div class="form-floating mb-3">
                <input class="form-control" type="number" id="divisi_id" placeholder="Masukan divisi id" name="divisi_id" value="<?php echo $data['divisi_id']; ?>" required />
                <label for="divisi_id">Divisi ID</label>
              </div>

              <div class="form-floating mb-3">
                <input class="form-control" type="number" id="kepala_departemen_id" placeholder="Masukan kepala departemen id" name="kepala_departemen_id" value="<?php echo $data['kepala_departemen_id']; ?>" required />
                <label for="kepala_departemen_id">Kepala Departemen ID</label>
              </div>

              <div class="form-floating mb-3">
                <textarea class="form-control" id="deskripsi" style="height: 100px" placeholder="Masukan deskripsi divisi"
                  name="deskripsi" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
                <label for="deskripsi">Deskripsi</label>
              </div>

              <div class="d-flex gap-2">
                <a href="departemen.php" class="btn btn-outline-secondary">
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

  <footer class="bg-success text-white text-center mt-5 py-4 fixed-bottom">
    <div class="container">
      <p class="mb-0">
        <i class="bi bi-c-circle me-1"></i>2025 Muhammad Andre Kurniawan. All rights reserved.
      </p>
      <small class="text-white-50">Sistem Manajemen Data Perusahaan</small>
    </div>
  </footer>
</body>

</html>