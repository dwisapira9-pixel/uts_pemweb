<?php
include "config/koneksi.php";

if(isset($_POST['simpan']))
{
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $tugas = $_POST['tugas'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "assets/uploads/".$foto
    );

    mysqli_query(
        $conn,
        "INSERT INTO anggota
        (nama,nim,tugas,foto)
        VALUES
        ('$nama','$nim','$tugas','$foto')"
    );

    echo "
    <script>
        alert('Data berhasil ditambahkan');
        window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Tambah Biodata</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control">
</div>

<div class="mb-3">
<label>NIM</label>
<input type="text" name="nim" class="form-control">
</div>

<div class="mb-3">
<label>Tugas</label>
<textarea name="tugas" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Foto</label>
<input type="file" name="foto" class="form-control">
</div>

<button type="submit" name="simpan" class="btn btn-success">
Simpan
</button>

</form>

</div>

</body>
</html>