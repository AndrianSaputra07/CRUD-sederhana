<?php
include "koneksi.php";
$result = mysqli_query($koneksi, "SELECT * FROM catatan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Aplikasi Catatan Sederhana</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f8;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      border-radius: 15px;
    }
    h2 {
      font-weight: 700;
      color: #2c3e50;
    }
    .table {
      border-radius: 10px;
      height: 400px;
      overflow: hidden;
    }
    .btn {
      border-radius: 10px;
    }
    .table th {
      background-color: #3498db;
      color: white;
    }
    .empty {
      text-align: center;
      color: #777;
      padding: 20px;
      font-style: italic;
    }
  </style>
</head>
<body class="container mt-5">
  <div class="card p-4">
    <h2 class="text-center mb-4"> Aplikasi Catatan Sederhana</h2>

    <div class="d-flex justify-content-between mb-3">
      <a href="tambah.php" class="btn btn-primary px-4">+ Tambah Catatan</a>
      <span class="text-muted align-self-center">Total: 
        <strong>
          <?php echo mysqli_num_rows($result); ?>
        </strong>
      </span>
    </div>

    <table class="table table-hover align-middle text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Isi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
          while ($data = mysqli_fetch_assoc($result)) {
            echo "
            <tr>
              <td>{$no}</td>
              <td class='fw-semibold text-start'>{$data['judul']}</td>
              <td class='text-start'>".nl2br(substr($data['isi'], 0, 100))."...</td>
              <td>
                <a href='edit.php?id={$data['id']}' class='btn btn-warning btn-sm me-1'>✏️ Edit</a>
                <a href='hapus.php?id={$data['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus catatan ini?\")'>🗑️ Hapus</a>
              </td>
            </tr>";
            $no++;
          }
        } else {
          echo "<tr><td colspan='4' class='empty'>Belum ada catatan.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

</body>
</html>
