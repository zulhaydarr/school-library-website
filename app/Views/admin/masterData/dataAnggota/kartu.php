<!DOCTYPE html>
<html>

<head>
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .card-container {
      position: relative;
      width: 85.6mm;
      height: 54mm;
      left: 180px;
      top: 100px;
    }

    .card-bg {
      left: 380px;
      width: 85.6mm;
      height: 54mm;
    }

    .card-profile {
      position: relative;
      width: 60px;
      top: -110px;
      left: 20px;
    }

    .text {
      position: absolute;
      color: #303781;
      font-size: 6pt;
      font-weight: bold;
    }

    .name {
      top: 66px;
      left: 125px;
    }

    .nism {
      top: 89px;
      left: 125px;
    }

    .class {
      top: 112px;
      left: 125px;
    }

    .address {
      top: 80px;
      left: 150px;
    }
  </style>
</head>

<body>
  <div class="card-container">
    <img src="<?= base_url('assets/img/template_kartu.png') ?>" class="card-bg">
    <?php if ($anggota['foto_anggota'] && $anggota['foto_anggota'] !== 'no-profil.png') : ?>
      <img src="<?= base_url('assets/profil/' . $anggota['foto_anggota']) ?>" class="card-profile">
    <?php else : ?>
      <img src="<?= base_url("assets/profil/no-profil.png") ?>" class="card-profile">
    <?php endif; ?>
    <div class="text name"><?= $anggota['fullname'] ?></div>
    <div class="text nism"><?= $anggota['nism'] ?></div>
    <div class="text class"><?= $anggota['kelas'] ?></div>
  </div>
</body>

</html>