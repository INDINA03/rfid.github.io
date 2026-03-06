<?php include "koneksi.php"; ?>

<h2>Data Absensi Perpustakaan</h2>

<table border="1" cellpadding="10">
<tr>
<th>Nama</th>
<th>Kelas</th>
<th>Tanggal</th>
<th>Jam</th>
</tr>

<?php
$data = mysqli_query($koneksi,"
SELECT siswa.nama, siswa.kelas, absensi.tanggal, absensi.jam
FROM absensi
JOIN siswa ON absensi.id_siswa = siswa.id_siswa
ORDER BY absensi.id_absensi DESC
");

while($d = mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['kelas'] ?></td>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['jam'] ?></td>
</tr>
<?php } ?>
</table>