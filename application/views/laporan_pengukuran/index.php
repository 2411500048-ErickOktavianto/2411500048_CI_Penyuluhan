<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Laporan Kunjungan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="<?= base_url(); ?>">Home</a>
            </li>
            <li class="breadcrumb-item active">Laporan Pengukuran</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-lg-12">

          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h4 class="mb-0">LAPORAN PENGUKURAN</h4>
            </div>

            <div class="card-body">
              <form action="<?= base_url('laporan_pengukuran/cetak') ?>" method="post" target="_blank">
                <button type="submit" class="btn btn-info w-100 text-white">
                  <i class="fas fa-print"></i> Cetak Laporan
                </button>
              </form>
            </div>

          </div>

        </div>
      </div>

    </div>
  </div>
  <!-- /.content -->

</div>
<!-- /.content-wrapper -->
