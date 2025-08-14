<?php
include 'koneksi.php';
// Mengambil nilai post
$karyawan_id = $_POST['karyawan_id'];

// Query
$query_hapus = "DELETE FROM karyawan WHERE karyawan_id = '$karyawan_id'";
$hapus = mysqli_query($db, $query_hapus);

// Cek
if ($hapus) {
    header('location: ../karyawan.php');
} else {
    echo "Gagal menghapus data";
}

?>