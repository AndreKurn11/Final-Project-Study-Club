<?php
include 'koneksi.php';

//mengambil Nilai Post
$divisi_id = $_POST['divisi_id'];
$nama_divisi = $_POST['nama_divisi'];
$kode_divisi = $_POST['kode_divisi'];
$kepala_divisi_id = $_POST['kepala_divisi_id'];
$lokasi = $_POST['lokasi'];
$deskripsi = $_POST['deskripsi'];
$tanggal_dibentuk = $_POST['tanggal_dibentuk'];

//query 
$query_update = "UPDATE divisi SET 
				nama_divisi='$nama_divisi',
				kode_divisi='$kode_divisi',
				kepala_divisi_id='$kepala_divisi_id',
				lokasi='$lokasi',
				deskripsi='$deskripsi'
				WHERE divisi_id='$divisi_id'";
$update = mysqli_query($db, $query_update);

if ($update) {
	header("location: ../divisi.php");
} else {
	echo "gagal";
}
