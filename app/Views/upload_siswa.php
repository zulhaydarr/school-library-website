<!DOCTYPE html>
<html>

<head>
  <title>Upload Data Siswa</title>
</head>

<body>
  <h2>Upload Data Siswa</h2>
  <?php if (session()->getFlashdata('success')) : ?>
    <p style="color: green;"><?= session()->getFlashdata('success') ?></p>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')) : ?>
    <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
  <?php endif; ?>
  <form action="<?= base_url('admin/insert-batch') ?>" method="post" enctype="multipart/form-data">
    <label for="file">Pilih file Excel:</label>
    <input type="file" name="file" id="file" required>
    <button type="submit">Upload</button>
  </form>
  <h2>Upload Data Buku</h2>
  <form action="<?= base_url('admin/insert-batch-buku') ?>" method="post" enctype="multipart/form-data">
    <label for="file">Pilih file Excel:</label>
    <input type="file" name="file" id="file" required>
    <button type="submit">Upload</button>
  </form>
</body>

</html>