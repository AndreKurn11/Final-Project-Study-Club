<?php
include "helper/koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Karyawan</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
    crossorigin="anonymous" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="css/styles.css" />
  <link
    rel="icon"
    href="https://i.pinimg.com/736x/87/89/01/878901eaaef7e7f43d6e94b5e5b90565.jpg"
    type="image/ico" />
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>
</head>

<body class="bg-light">
  <header class="bg-success text-white text-center py-4 mb-4">
    <div class="container">
      <h1 class="mb-0">Sistem Manajemen Data Perusahaan</h1>
      <small class="text-white-50">Data Karyawan</small>
    </div>
  </header>

  <main class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="card shadow border-0">
          <div class="card-body p-4 bg-success-subtle">

            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="card-title mb-0 text-success fw-bold">Daftar Karyawan</h5>
              <a
                href="tambah_data_karyawan.php"
                class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data
              </a>
            </div>

            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead class="table-success">
                  <tr>
                    <th scope="col" class="text-center">No</th>
                    <th scope="col">Nama Lengkap</th>
                    <th scope="col">NIK</th>
                    <th scope="col">Email</th>
                    <th scope="col">Telepon</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Tanggal Lahir</th>
                    <th scope="col">Jenis Kelamin</th>
                    <th scope="col">Divisi ID</th>
                    <th scope="col">Departemen ID</th>
                    <th scope="col">Jabatan</th>
                    <th scope="col">Tanggal Masuk</th>
                    <th scope="col">Status Kerja</th>
                    <th scope="col" class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  $query_tampil = "SELECT * FROM karyawan";
                  $tampil = mysqli_query($db, $query_tampil);
                  while ($data = mysqli_fetch_array($tampil)) {
                  ?>
                    <tr>
                      <td class="text-center"><?php echo $no++; ?></td>
                      <td class="fw-semibold"><?php echo $data['nama_lengkap']; ?></td>
                      <td>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                          <?php echo $data['nik']; ?>
                        </span>
                      </td>
                      <td><?php echo $data['email']; ?></td>
                      <td><?php echo $data['telepon']; ?></td>
                      <td><?php echo $data['alamat']; ?></td>
                      <td><?php echo $data['tanggal_lahir']; ?></td>
                      <td>
                        <span class="badge <?php echo $data['jenis_kelamin'] == 'L' ? 'bg-primary' : 'bg-info'; ?> text-white">
                          <?php echo $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                        </span>
                      </td>
                      <td><?php echo $data['karyawan_id']; ?></td>
                      <td><?php echo $data['departemen_id']; ?></td>
                      <td><?php echo $data['jabatan']; ?></td>
                      <td><?php echo $data['tanggal_masuk']; ?></td>
                      <td>
                        <span class="badge <?php echo $data['status_kerja'] == 'Aktif' ? 'bg-success' : 'bg-secondary'; ?> text-white">
                          <?php echo $data['status_kerja']; ?>
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="d-flex gap-2">
                          <form action="edit_karyawan.php" method="POST">
                            <input type="hidden" name="karyawan_id" value="<?php echo $data['karyawan_id']; ?>">
                            <button type="submit" class="btn btn-outline-warning btn-sm me-1">
                              <i class="bi bi-pencil-square"></i>
                            </button>
                          </form>
                          <button
                            class="btn btn-outline-danger btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#hapus_karyawan<?php echo $data['karyawan_id']; ?>">
                            <i class="bi bi-trash"></i>
                          </button>
                          <form action="helper/delete_karyawan.php" method="POST">
                            <input type="hidden" name="karyawan_id" value="<?php echo $data['karyawan_id']; ?>">
                            <div class="modal fade" id="hapus_karyawan<?php echo $data['karyawan_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data Mahasiwa</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
                                    Apakah anda yakin ingin menghapus data ini?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="submit" class="btn btn-danger">Gas Hapus</button>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
              <nav>
                <ul class="pagination">
                  <li class="page-item">
                    <a class="page-link bg-success border-success text-white" href="divisi.php">
                      Divisi
                    </a>
                  </li>
                  <li class="page-item">
                    <a class="page-link bg-success border-success text-white" href="departemen.php">
                      Departemen
                    </a>
                  </li>
                  <li class="page-item">
                    <a class="page-link bg-success border-success text-white" href="karyawan.php">
                      Karyawan
                    </a>
                  </li>
                </ul>
              </nav>
            </div>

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