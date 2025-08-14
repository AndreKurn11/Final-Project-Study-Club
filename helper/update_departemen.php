<?php
include "koneksi.php";

$departemen_id = $_POST['departemen_id'];
$nama_departemen = $_POST['nama_departemen'];
$kode_departemen = $_POST['kode_departemen'];
$divisi_id = $_POST['divisi_id'];
$kepala_departemen_id = $_POST['kepala_departemen_id'];
$deskripsi = $_POST['deskripsi'];

$query_update = "UPDATE departemen SET 
    nama_departemen='$nama_departemen',
    kode_departemen='$kode_departemen',
    divisi_id='$divisi_id',
    kepala_departemen_id='$kepala_departemen_id',
    deskripsi='$deskripsi'
    WHERE departemen_id='$departemen_id'";

if (mysqli_query($db, $query_update)) {
    header("Location: ../departemen.php");
} else {
    echo "Error: " . mysqli_error($db);
}
?>
