<?php
include 'koneksi.php';
//mengambil nilai post

$nama_lengkap = $_POST['nama_lengkap'];
$nik = $_POST['nik'];
$email = $_POST['email'];
$telepon = $_POST['telepon'];
$alamat = $_POST['alamat'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$divisi_id = $_POST['divisi_id'];
$departemen_id = $_POST['departemen_id'];
$jabatan = $_POST['jabatan'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$status_kerja = $_POST['status_kerja'];

//query
$query_simpan = "INSERT INTO karyawan (nama_lengkap, nik, email, telepon, alamat, tanggal_lahir, jenis_kelamin, divisi_id, departemen_id, jabatan, tanggal_masuk, status_kerja) 
				values ('$nama_lengkap', '$nik', '$email', '$telepon', '$alamat', '$tanggal_lahir', '$jenis_kelamin', '$divisi_id', '$departemen_id', '$jabatan', '$tanggal_masuk', '$status_kerja') ";

$simpan = mysqli_query($db, $query_simpan);

//cek
if ($simpan) {
	header("location: ../karyawan.php");
} else {
	echo "gagal";
}