<?php
include 'koneksi.php';
// Mengambil nilai post
$departemen_id = $_POST['departemen_id'];

// Query
$query_hapus = "DELETE FROM departemen WHERE departemen_id = '$departemen_id'";
$hapus = mysqli_query($db, $query_hapus);

// Cek
if ($hapus) {
    header('location: ../departemen.php');
} else {
    echo "Gagal menghapus data";
}

?>