<?php
include 'koneksi.php';
//mengambil nilai post

$nama_departemen = $_POST['nama_departemen'];
$kode_departemen = $_POST['kode_departemen'];
$divisi_id = $_POST['divisi_id'];
$kepala_departemen_id = $_POST['kepala_departemen_id'];
$deskripsi = $_POST['deskripsi'];

//query
$query_simpan = "INSERT INTO departemen (nama_departemen, kode_departemen, divisi_id, kepala_departemen_id, deskripsi) 
				values ('$nama_departemen', '$kode_departemen', '$divisi_id', '$kepala_departemen_id', '$deskripsi') ";

$simpan = mysqli_query($db, $query_simpan);

//cek
if ($simpan) {
	header("location: ../departemen.php");
} else {
	echo "gagal";
}