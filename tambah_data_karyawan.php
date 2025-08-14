<?php
include "helper/koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Data Karyawan</title>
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
      <small class="text-white-50">Tambah Data Karyawan</small>
    </div>
  </header>

  <main class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card shadow border-0">
          <div class="card-body p-4 bg-success-subtle">
            <div class="mb-4">
              <h5 class="mb-0 text-success fw-bold">Form Tambah Karyawan</h5>
              <small class="text-muted">Lengkapi semua informasi karyawan baru</small>
            </div>

            <form action="helper/add_karyawan.php" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input class="form-control" type="text" id="nama_lengkap" placeholder="Masukan nama lengkap" name="nama_lengkap" required />
                    <label for="nama_lengkap">Nama Lengkap</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input class="form-control" type="text" id="nik" placeholder="Masukan NIK" name="nik" required />
                    <label for="nik">NIK</label>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input class="form-control" type="email" id="email" placeholder="Masukan email" name="email" required />
                    <label for="email">Email</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input class="form-control" type="text" id="telepon" placeholder="Masukan nomor telepon" name="telepon" required />
                    <label for="telepon">Telepon</label>
                  </div>
                </div>
              </div>

              <div class="form-floating mb-3">
                <textarea class="form-control" id="alamat" style="height: 80px" placeholder="Masukan alamat lengkap" name="alamat" required></textarea>
                <label for="alamat">Alamat</label>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label fw-semibold text-success">Tanggal Lahir</label>
                    <input class="form-control" type="date" id="tanggal_lahir" name="tanggal_lahir" required />
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label fw-semibold text-success">Jenis Kelamin</label>
                    <div class="d-flex gap-4 mt-2">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" id="laki" name="jenis_kelamin" value="L" required />
                        <label class="form-check-label" for="laki">Laki-laki</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" id="perempuan" name="jenis_kelamin" value="P" required />
                        <label class="form-check-label" for="perempuan">Perempuan</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input class="form-control" type="number" id="divisi_id" placeholder="Masukan divisi ID" name="divisi_id" required />
                    <label for="divisi_id">Divisi ID</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input class="form-control" type="number" id="departemen_id" placeholder="Masukan departemen ID" name="departemen_id" required />
                    <label for="departemen_id">Departemen ID</label>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input class="form-control" type="text" id="jabatan" placeholder="Masukan jabatan" name="jabatan" required />
                    <label for="jabatan">Jabatan</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="tanggal_masuk" class="form-label fw-semibold text-success">Tanggal Masuk</label>
                    <input class="form-control" type="date" id="tanggal_masuk" name="tanggal_masuk" required />
                  </div>
                </div>
              </div>

              <div class="mb-4">
                <label class="form-label fw-semibold text-success" for="status_kerja">Status Kerja</label>
                <select class="form-select" name="status_kerja" id="status_kerja" required>
                  <option disabled selected value="">Pilih status kerja</option>
                  <option value="Tetap">Tetap</option>
                  <option value="Kontrak">Kontrak</option>
                  <option value="Magang">Magang</option>
                </select>
              </div>

              <div class="d-flex gap-2">
                <a href="karyawan.php" class="btn btn-outline-secondary">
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