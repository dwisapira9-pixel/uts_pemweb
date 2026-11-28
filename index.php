<?php
include "config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>UTS Pemweb</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<a href="tambah.php" class="btn btn-success mb-3">
Tambah Data
</a>

<div class="row">

<?php

$data = mysqli_query(
$conn,
"SELECT * FROM anggota"
);

while($d = mysqli_fetch_array($data))
{

?>

<div class="col-md-4">

<div class="card">

<img
src="assets/uploads/<?php echo $d['foto']; ?>"
height="250"
style="object-fit:cover;">

<div class="card-body">

<h5>
<?php echo $d['nama']; ?>
</h5>

<p>
<?php echo $d['nim']; ?>
</p>

<p>
<?php echo $d['tugas']; ?>
</p>

<a
href="edit.php?id=<?php echo $d['id']; ?>"
class="btn btn-warning">

Edit

</a>

<a
href="hapus.php?id=<?php echo $d['id']; ?>"
class="btn btn-danger">

Hapus

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

</body>
</html>