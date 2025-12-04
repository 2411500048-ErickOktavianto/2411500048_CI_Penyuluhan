<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

        <div class="col-sm-6">
          <h1 class="m-0">Tambah Data Orang Tua</h1>
        </div><!-- /.col -->

        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Tambah Data Orang Tua</li>
          </ol>
        </div><!-- /.col -->

      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambah Ortu</h5>

              <p class="card-text">
                <form method="post" action="">
                  <div class="mb-3">
                    <label for="nama_ibu" class="form-label">Nama Ibu</label>
                    <input type="text" class="form-control" name="nama_ibu" id="nama_ibu"
                           aria-describedby="Nama Ibu">
                  </div>

                  <div class="mb-3">
                    <label for="nama_ayah" class="form-label">Nama Ayah</label>
                    <input type="text" class="form-control" name="nama_ayah" id="nama_ayah"
                    aria-describedby="Nama Ayah">
                  </div>

                  <div class="mb-3">
                    <label for="hubungan" class="form-label">Hubungan</label>
                    <select class="form-control" name="hubungan" id="hubungan">
                      <option disabled selected>--- Pilih Jenis Hubungan ---</option>
                      <option value="kandung">Kandung</option>
                      <option value="bukan kandung">Bukan Kandung</option>
                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="telp" class="form-label">Nama Telp</label>
                    <input type="number" class="form-control" name="telp" id="telp"
                           aria-describedby="Nama Ayah">
                  </div>

                  <div class="mb-3">
                    <label for="alamat" class="form-label">Deskripsi</label>
                    <textarea name="alamat" id="alamat" cols="30" rows="10"
                    class="form-control"></textarea>
                  </div>

                  <a href="<?= base_url('ortu'); ?>" class="btn btn-danger">Kembali</a>
                  <button type="submit" class="btn btn-primary">Tambah</button>

                </form>
              </p>

            </div><!-- /.card-body -->
          </div><!-- /.card -->

        </div><!-- /.col-lg-12 -->
      </div><!-- /.row -->

    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content -->

</div>
<!-- /.content-wrapper -->
