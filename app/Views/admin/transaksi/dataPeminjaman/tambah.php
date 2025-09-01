<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Tambah Peminjaman</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/transaksi/peminjaman') ?>">Data Peminjaman</a></li>
            <li class="breadcrumb-item active">Tambah Pinjam</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <form action="<?= base_url('/admin/transaksi/peminjaman/tambah') ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-sm-5">
                    <table class="table table-striped">
                      <tr class="bg-primary">
                        <td colspan="3">Data Transaksi</td>
                      </tr>
                      <tr>
                        <td>Kode Peminjaman</td>
                        <td>:</td>
                        <td>
                          <input type="text" name="kode_pinjam" value="<?= esc($kode_pinjam) ?>" readonly class="form-control">
                        </td>
                      </tr>
                      <tr>
                        <td>Tgl Peminjaman</td>
                        <td>:</td>
                        <td>
                          <input type="date" value="<?= date('Y-m-d'); ?>" name="tgl" class="form-control">
                        </td>
                      </tr>
                      <tr>
                        <td>NISM</td>
                        <td>:</td>
                        <td>
                          <div class="input-group">
                            <input type="text" class="form-control" required autocomplete="off" name="nism" id="search-box" placeholder="NISM" type="text" value="">
                            <span class="input-group-btn">
                              <a data-toggle="modal" data-target="#TableAnggota" class="btn btn-primary"><i class="fa fa-search"></i></a>
                            </span>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Biodata</td>
                        <td>:</td>
                        <td>
                          <div id="result_tunggu">
                            <p style="color:red">* Belum Ada Hasil</p>
                          </div>
                          <div id="result"></div>
                        </td>
                      </tr>
                      <tr>
                        <td>Lama Peminjaman</td>
                        <td>:</td>
                        <td>
                          <input type="number" placeholder="Lama Pinjam Contoh : 2 Hari (2)" value="<?= $lama_peminjaman ?>" name="lama" class="form-control" readonly>
                        </td>
                      </tr>
                    </table>
                  </div>
                  <div class="col-sm-7">
                    <table class="table table-striped">
                      <tr class="bg-primary">
                        <td colspan="3">Pinjam Buku</td>
                      </tr>
                      <tr>
                        <td>
                          <a data-toggle="modal" data-target="#TableBuku" class="btn btn-primary">Pilih Buku</a>
                        </td>
                      </tr>
                      <tr>
                        <!-- <td>Data Buku</td>
                        <td>:</td> -->
                        <td>
                          <input type="hidden" id="hiddenBooksField" name="books" value="">
                          <div id="result_tunggu_buku">
                            <p style="color:red">* Belum Ada Hasil</p>
                          </div>
                          <div id="result_buku">
                          </div>
                          <div id="maxBooksAlert" class="alert alert-danger" style="display: none;">
                            Maksimal <?= $maksimal_buku; ?> buku yang dapat dipinjam
                          </div>
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>
                <!-- Input hidden untuk menyimpan data buku yang dipilih -->
                <div class="d-flex justify-content-end">
                  <a href="<?= base_url('/admin/transaksi/peminjaman') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
                  <button id="konfirmasiPinjam" type="submit" class="btn btn-success btn-md">Pinjam</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>


<!-- Modal for Anggota -->
<div class="modal fade" id="TableAnggota">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Add Anggota</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div id="modal_body" class="modal-body fileSelection2">
        <table id="tabel-tambah-anggota" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>NISM</th>
              <th>Nama</th>
              <th>Kelas</th>
              <th>Opsi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
            foreach ($anggota as $item) { ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= esc($item['nism']); ?></td>
                <td><?= esc($item['fullname']); ?></td>
                <td><?= esc($item['kelas']); ?></td>
                <td>
                  <button class="btn btn-primary btn-sm select-file" data-id="<?= $item['nism']; ?>"><i class="fa fa-check"></i> Pilih</button>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Buku -->
<div class="modal fade" id="TableBuku">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Buku</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div id="modal_body" class="modal-body fileSelection1">
        <table id="tabel-tambah-buku" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Buku</th>
              <th>ISBN</th>
              <th>Title</th>
              <th>Penerbit</th>
              <th>Tahun Buku</th>
              <th>Stok Buku</th>
              <th>Opsi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
            foreach ($buku as $item) { ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $item['kode_buku']; ?></td>
                <td><?= $item['isbn']; ?></td>
                <td><?= $item['judul']; ?></td>
                <td><?= $item['nama_penerbit']; ?></td>
                <td><?= $item['tahun_terbit']; ?></td>
                <td><?= $item['stok']; ?></td>
                <td>
                  <button class="btn btn-primary btn-sm select-file1" data-id="<?= $item['id_buku']; ?>"><i class="fa fa-check"></i> Pilih</button>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?= $this->section('scripts'); ?>
<script>
  // Tabel Data Penerbit
  $("#tabel-tambah-buku").DataTable({
    // "order": [
    //   [5, "desc"]
    // ],
    "responsive": true,
    "lengthChange": true,
    "autoWidth": false,
    "scrollX": true,
    "paging": true,
    "layout": {
      "topStart": {
        "buttons ": ['pageLength']
      },
    },
  });
</script>
<script>
  // Tabel Data Penerbit
  $("#tabel-tambah-anggota").DataTable({
    // "order": [
    //   [5, "desc"]
    // ],
    "responsive": true,
    "lengthChange": true,
    "autoWidth": false,
    "scrollX": true,
    "paging": true,
    "layout": {
      "topStart": {
        "buttons ": ['pageLength']
      },
    },
  });
</script>

<!-- Tambah Peminjaman -->
<script>
  $(document).ready(function() {
    let selectedBooks = [];
    const maxBooks = <?= $maksimal_buku; ?>;

    const updateHiddenField = () => {
      document.getElementById('hiddenBooksField').value = JSON.stringify(selectedBooks);
    };

    $('form').on('submit', updateHiddenField);

    const updateSelectedBooks = () => {
      let resultHtml = `<table class="table table-striped">
          <thead>
            <tr><th>Kode Buku</th><th>Judul Buku</th><th>Pengarang</th><th>Penerbit</th><th>Opsi</th></tr>
          </thead><tbody class="text-sm">`;

      const requests = selectedBooks.map(bookId => $.ajax({
        type: "POST",
        url: "/admin/transaksi/getBookDetails",
        data: {
          id_buku: bookId
        },
        beforeSend: () => $("#result_buku").html("") && $("#result_tunggu_buku").html('<p style="color:green"><blink>tunggu sebentar</blink></p>'),
        success: response => {
          if (response.status === 'success') {
            const {
              kode_buku,
              judul,
              pengarang,
              nama_penerbit
            } = response.data;
            resultHtml += `<tr>
                <td>${kode_buku || '-'}</td>
                <td>${judul || '-'}</td>
                <td>${pengarang || '-'}</td>
                <td>${nama_penerbit || '-'}</td>
                <td><button class="btn btn-danger btn-sm delete-book" data-id="${bookId}">Hapus</button></td>
              </tr>`;
          }
        },
        error: xhr => console.error(xhr.responseText)
      }));

      $.when(...requests).then(() => {
        resultHtml += '</tbody></table>';
        $("#result_buku").html(resultHtml);
        $("#result_tunggu_buku").html('');

        $(".delete-book").click(function() {
          const bookId = $(this).attr("data-id");
          selectedBooks = selectedBooks.filter(id => id !== bookId);
          updateSelectedBooks();
          if (selectedBooks.length < maxBooks) {
            $("#maxBooksAlert").hide();
          }
        });
      });
    };

    $(".select-file1").click(function() {
      const dataId = $(this).attr("data-id");
      if (selectedBooks.length >= maxBooks) {
        $("#maxBooksAlert").show();
      } else if (!selectedBooks.includes(dataId)) {
        selectedBooks.push(dataId);
      }
      $('#TableBuku').modal('hide');
      updateSelectedBooks();
    });

    $("#konfirmasiPinjam").click(function() {
      $.ajax({
        type: "POST",
        url: "/admin/transaksi/peminjaman/tambah",
        data: {
          nism: $("input[name='nism']").val(),
          bookss: JSON.stringify(selectedBooks)
        },
        success: response => console.log(response),
        error: xhr => {
          console.error(xhr.responseText);
          alert("Terjadi kesalahan saat memproses peminjaman!");
        }
      });
    });

    $(".fileSelection2 .select-file").click(function() {
      const dataId = $(this).attr("data-id");
      $("input[name='nism']").val(dataId);
      $('#TableAnggota').modal('hide');
      $.ajax({
        type: "POST",
        url: "/admin/transaksi/getAnggotaDetails",
        data: {
          nism: dataId
        },
        beforeSend: () => $("#result").html("") && $("#result_tunggu").html('<p style="color:green"><blink>tunggu sebentar</blink></p>'),
        success: response => {
          if (response.status === 'success') {
            const {
              nism,
              fullname,
              kelas,
              alamat
            } = response.data;
            $("#result").html(`
                <table class="table table-striped">
                  <tr><td>NISM</td><td>:</td><td>${nism || '-'}</td></tr>
                  <tr><td>Nama Lengkap</td><td>:</td><td>${fullname || '-'}</td></tr>
                  <tr><td>Kelas</td><td>:</td><td>${kelas || '-'}</td></tr>
                  <tr><td>Alamat</td><td>:</td><td>${alamat || '-'}</td></tr>
                </table>`);
          } else {
            $("#result").html(`<p style="color:red">${response.message}</p>`);
          }
          $("#result_tunggu").html('');
        },
        error: xhr => {
          console.error(xhr.responseText);
          $("#result_tunggu").html('<p style="color:red">Error occurred!</p>');
        }
      });
    });

    $("#search-box").keyup(function() {
      const query = $(this).val();
      if (query === "") {
        $("#result").html('<p style="color:red">* Belum Ada Hasil</p>');
        return;
      }
      $.ajax({
        type: "POST",
        url: "/admin/transaksi/getAnggotaDetails",
        data: {
          nism: query
        },
        beforeSend: () => $("#result").html("") && $("#result_tunggu").html('<p style="color:green"><blink>tunggu sebentar</blink></p>'),
        success: response => {
          if (response.status === 'success') {
            const {
              nism,
              fullname,
              kelas,
              alamat
            } = response.data;
            $("#result").html(`
                <table class="table table-striped">
                  <tr><td>NISM</td><td>:</td><td>${nism || '-'}</td></tr>
                  <tr><td>Nama Lengkap</td><td>:</td><td>${fullname || '-'}</td></tr>
                  <tr><td>Kelas</td><td>:</td><td>${kelas || '-'}</td></tr>
                  <tr><td>Alamat</td><td>:</td><td>${alamat || '-'}</td></tr>
                </table>`);
          } else {
            $("#result").html(`<p style="color:red">${response.message}</p>`);
          }
          $("#result_tunggu").html('');
        },
        error: xhr => {
          console.error(xhr.responseText);
          $("#result_tunggu").html('<p style="color:red">Error occurred!</p>');
        }
      });
    });
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>