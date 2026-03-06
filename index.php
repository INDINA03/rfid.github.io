<?php include "koneksi.php"; ?>

<h2>SIMULASI SCAN RFID PERPUSTAKAAN</h2>

<form method="POST">

Masukkan ID Pengguna (RFID):
<br><br>

<input type="text" name="id_pengguna" required>

<br><br>

Keperluan:
<br>

<select name="keperluan">
<option value="Membaca Buku">Membaca Buku</option>
<option value="Mengerjakan Tugas">Mengerjakan Tugas</option>
<option value="Meminjam Buku">Meminjam Buku</option>
<option value="Mengembalikan Buku">Mengembalikan Buku</option>
</select>

<br><br>

<button type="submit">SCAN</button>

</form>

<?php

if(isset($_POST['id_pengguna'])){

$id = $_POST['id_pengguna'];
$keperluan = $_POST['keperluan'];

$cek = mysqli_query($koneksi,"SELECT * FROM siswa WHERE id_pengguna='$id'");
$data = mysqli_fetch_assoc($cek);

if($data){

$tanggal = date("Y-m-d");
$jam = date("H:i:s");

$nis = $data['nis'];
$nama = $data['nama'];
$program = $data['program_keahlian'];
$kelas = $data['kelas'];


// cek apakah sudah masuk tapi belum keluar
$cek_absen = mysqli_query($koneksi,"SELECT * FROM absensi 
WHERE id_pengguna='$id' AND tanggal='$tanggal' AND jam_keluar IS NULL");

if(mysqli_num_rows($cek_absen) == 0){

// JAM MASUK

mysqli_query($koneksi,"INSERT INTO absensi
(tanggal,id_pengguna,nis,nama,program_keahlian,kelas,jam_masuk,keperluan)
VALUES
('$tanggal','$id','$nis','$nama','$program','$kelas','$jam','$keperluan')");

echo "<p style='color:green'>Jam Masuk - $nama</p>";

}

else{

// JAM KELUAR

mysqli_query($koneksi,"UPDATE absensi SET jam_keluar='$jam'
WHERE id_pengguna='$id' AND tanggal='$tanggal' AND jam_keluar IS NULL");

echo "<p style='color:blue'>Jam Keluar - $nama</p>";

}

}

else{

echo "<p style='color:red'>ID Tidak Terdaftar</p>";

}

}

?>