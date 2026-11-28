<?php

include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query(
$conn,
"SELECT * FROM anggota WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

if(isset($_POST['update']))
{
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $tugas = $_POST['tugas'];

    mysqli_query(
    $conn,
    "UPDATE anggota SET
    nama='$nama',
    nim='$nim',
    tugas='$tugas'
    WHERE id='$id'"
    );

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Edit Biodata</h2>

<form method="POST">

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
value="<?php echo $d['nama']; ?>">

</div>

<div class="mb-3">

<label>NIM</label>

<input
type="text"
name="nim"
class="form-control"
value="<?php echo $d['nim']; ?>">

</div>

<div class="mb-3">

<label>Tugas</label>

<textarea
name="tugas"
class="form-control"><?php echo $d['tugas']; ?></textarea>

</div>

<button
type="submit"
name="update"
class="btn btn-primary">

Update

</button>

</form>

</div>

</body>
</html>