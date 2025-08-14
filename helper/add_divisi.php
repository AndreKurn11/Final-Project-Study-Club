<?php
include 'koneksi.php';
//mengambil nilai post

$nama_divisi = $_POST['nama_divisi'];
$kode_divisi = $_POST['kode_divisi'];
$kepala_divisi_id = $_POST['kepala_divisi_id'];
$lokasi = $_POST['lokasi'];
$deskripsi = $_POST['deskripsi'];
$tanggal_dibentuk = $_POST['tanggal_dibentuk'];

//query
$query_simpan = "INSERT INTO divisi (nama_divisi, kode_divisi, kepala_divisi_id, lokasi, deskripsi, tanggal_dibentuk) 
				values ('$nama_divisi', '$kode_divisi', '$kepala_divisi_id', '$lokasi', '$deskripsi', '$tanggal_dibentuk') ";

$simpan = mysqli_query($db, $query_simpan);

//cek
if ($simpan) {
	header("location: ../divisi.php");
} else {
	echo "gagal";
}