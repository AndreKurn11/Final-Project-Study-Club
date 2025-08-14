<?php
include 'koneksi.php';
// Mengambil nilai post
$divisi_id = $_POST['divisi_id'];

// Query
$query_hapus = "DELETE FROM divisi WHERE divisi_id = '$divisi_id'";
$hapus = mysqli_query($db, $query_hapus);

// Cek
if ($hapus) {
    header('location: ../divisi.php');
} else {
    echo "Gagal menghapus data";
}

?>