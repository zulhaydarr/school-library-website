<?= $this->extend('anggota/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
<div class="content-wrapper mb-5">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Katalog Buku</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Katalog Buku</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="card">
      <div class="card-body pb-0">
        <div class="row">
          <div class="col-md-12">
            <?php if (session()->getFlashdata('msg_error')) : ?>
              <div id="error-message" class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('msg_error') ?>
              </div>
            <?php endif; ?>
            <div id="maxBooksAlert" class="alert alert-secondary">
              <?php
              $keranjang = session()->get('keranjang') ?? [];
              $jumlahDipinjam = count($keranjang);
              ?>
              Maksimal <?= $maksimal_buku; ?> buku yang dapat dipinjam (Tersisa <?= $maksimal_buku - $jumlahDipinjam; ?> buku)
            </div>
          </div>
        </div>
        <div class="mb-3">
          <input type="text" id="searchInput" class="form-control" placeholder="Masukkan judul atau penulis">
        </div>
        <div id="bookResults" class="row"></div>
      </div>
      <div class="card-footer d-flex justify-content-between mt-4">
        <div id="pagination-info"></div>
        <div id="pagination-container"></div>
      </div>
    </div>
  </section>
</div>

<?= $this->section('scripts'); ?>
<!-- Pagination -->
<script src="<?= base_url() ?>/plugins/pagination/pagination.js"></script>
<script>
  function debounce(func, wait) {
    let timeout;
    return function(...args) {
      const context = this;
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(context, args), wait);
    };
  }

  $(document).ready(function() {
    function fetchBooks(searchTerm, pageNumber) {
      return $.ajax({
        url: '/anggota/katalog/search',
        type: 'GET',
        data: {
          searchTerm: searchTerm,
        }
      });
    }

    function renderBooks(data) {
      $('#bookResults').empty();
      if (data.books.length > 0) {
        data.books.forEach(function(book) {
          $('#bookResults').append(`
                <div class="col-12 col-sm-6 col-md-3 d-flex align-items-stretch flex-column">
                    <div class="card d-flex flex-fill">
                        <div class="card-body d-flex flex-column p-0">
                            <div class="book-cover text-center" style="position: relative;">
                                <a href="/assets/cover_buku/${book.cover}">
                                    <img src="/assets/cover_buku/${book.cover}" alt="cover-buku" class="img-fluid" style="width: 70%; height: 250px; object-fit: contain;">
                                </a>
                                <div class="p-2 text-center" style="position: absolute; bottom: 0; width: 100%; background: rgba(0, 0, 0, 0.5); color: white;">
                                    <div class="lead m-0 text-truncate" style="max-width: 100%;"><b>${book.judul}</b></div>
                                </div>
                            </div>
                            <div class="d-flex flex-row justify-content-between p-1 mt-2">
                                <div class="book-details">
                                    <p class="text-muted text-sm" style="max-width: 100%;"><i class="fas fa-user bg-secondary rounded p-1"></i> <b>Pengarang: </b> ${book.pengarang || '-'}</p>
                                    <p class="text-muted text-sm"><i class="fas fa-building bg-secondary rounded p-1"></i> <b>Penerbit: </b> ${book.nama_penerbit || '-'}</p>
                                    <p class="text-muted text-sm"><i class="fas fa-layer-group bg-info rounded p-1"></i> <b>Tersedia: </b> ${book.stok - book.dipinjam || '-'} buku</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="text-right">
                                <a href="/anggota/katalog/detail/${book.id_buku}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-book"></i> Detail Buku
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `);
        });
      } else {
        $('#bookResults').append(`
            <div class="col-12">
                <div class="alert alert-warning" role="alert">
                    Data buku tidak ditemukan.
                </div>
            </div>
        `);
      }
    }

    function initPagination(searchTerm) {
      fetchBooks(searchTerm, 1).done(function(response) {
        $('#pagination-container').pagination({
          dataSource: response.books,
          locator: 'books',
          totalNumber: response.total,
          pageSize: 12,
          showNavigator: true,
          formatNavigator: '<%= rangeStart %>- <%= rangeEnd %> of <%= totalNumber %> items',
          showPrevious: true,
          showNext: true,
          callback: function(data, pagination) {
            renderBooks({
              books: data
            });
          },
          className: 'paginationjs-theme-blue paginationjs-big'
        });
      });
    }

    const searchBooks = debounce(function() {
      const searchTerm = $('#searchInput').val();
      initPagination(searchTerm);
    }, 500);

    $('#searchInput').on('keyup', searchBooks);

    initPagination('');
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>