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
              <h5 class="card-title">Tambah Anak</h5>

              <p class="card-text">
                <form method="post">

                <!-- Orang Tua -->
                <div class="mb-3">
                  <label>Orang Tua</label>
                  <select name="ortu_id" class="form-control" required>
                    <option value="">-- Pilih Orang Tua --</option>
                    <?php foreach ($ortu as $o): ?>
                      <option value="<?= $o['id_ortu']; ?>">
                        Nama Ayah : <?= $o['nama_ayah']; ?> - Nama Ibu : <?= $o['nama_ibu']; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>


                  <!-- Nama Anak -->
                  <div class="mb-3">
                    <label>Nama Anak</label>
                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan Nama Anak">
                  </div>

                  <!-- NIK -->
                  <div class="mb-3">
                    <label>NIK</label>
                    <input type="number" name="nik" class="form-control" required placeholder="Masukkan NIK">
                  </div>

                  <!-- Jenis Kelamin -->
                  <div class="mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jk" class="form-control" required>
                      <option value="">-- Pilih --</option>
                      <option value="Laki-laki">Laki-laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>

                  <!-- Tanggal Lahir -->
                  <div class="mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control" required placeholder="Masukkan Tanggal Lahir">
                  </div>

                  <!-- Berat Badan -->
                  <div class="mb-3">
                    <label>Berat Badan Lahir (kg)</label>
                    <input type="number" step="0.01" min="0" name="bb_lahir" class="form-control" placeholder="Masukkan Berat Badan Lahir">
                  </div>

                  <!-- Tinggi Badan -->
                  <div class="mb-3">
                    <label>Tinggi Badan Lahir (cm)</label>
                    <input type="number" name="tb_lahir" class="form-control" placeholder="Masukkan Tinggi Badan Lahir">
                  </div>

                  <!-- Golongan Darah -->
                  <div class="mb-3">
                    <label>Golongan Darah</label>
                    <select name="goldar" class="form-control">
                      <option value="">-- Pilih --</option>
                      <option value="A">A</option>
                      <option value="B">B</option>
                      <option value="AB">AB</option>
                      <option value="O">O</option>
                    </select>
                  </div>

                  <a href="<?= base_url('anak'); ?>" class="btn btn-danger">Kembali</a>
                  <button type="submit" class="btn btn-primary">Simpan</button>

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
