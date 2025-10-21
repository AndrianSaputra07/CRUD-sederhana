<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM catatan WHERE id=$id"));

if (isset($_POST['update'])) {
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];

  mysqli_query($koneksi, "UPDATE catatan SET judul='$judul', isi='$isi' WHERE id=$id");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Catatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2 class="mb-4 text-center">Edit Catatan</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Judul</label>
      <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Isi</label>
      <textarea name="isi" class="form-control" required><?= $data['isi'] ?></textarea>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</body>
</html>
