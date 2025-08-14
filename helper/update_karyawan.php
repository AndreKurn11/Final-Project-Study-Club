<?php
include 'koneksi.php';

//mengambil Nilai Post
$karyawan_id = $_POST['karyawan_id'];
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
$query_update = "UPDATE karyawan SET 
				nama_lengkap='$nama_lengkap',
				nik='$nik',
				email='$email',
				telepon='$telepon',
				alamat='$alamat',
				tanggal_lahir='$tanggal_lahir',
				jenis_kelamin='$jenis_kelamin',
				divisi_id='$divisi_id',
				departemen_id='$departemen_id',
				jabatan='$jabatan',
				tanggal_masuk='$tanggal_masuk',
				status_kerja='$status_kerja'
				WHERE karyawan_id='$karyawan_id'";
$update = mysqli_query($db, $query_update);

if ($update) {
	header("location: ../karyawan.php");
} else {
	echo "gagal";
}
