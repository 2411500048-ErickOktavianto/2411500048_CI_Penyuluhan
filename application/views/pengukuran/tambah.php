<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

        <div class="col-sm-6">
          <h1 class="m-0">Tambah Data Kunjungan</h1>
        </div><!-- /.col -->

        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Tambah Kunjungan</li>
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
              <h5 class="card-title">Tambah Pengukuran</h5>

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
                    <select name="anak_id" class="form-control" required>
                      <option value="">-- Pilih Nama Anak --</option>
                      <?php foreach ($anak as $k): ?>
                        <option value="<?= $k['id_anak']; ?>">
                        <?= $k['nama']; ?>
                      </option>
                      <?php endforeach; ?>
                    </select>
                </div>
                  <!-- Tanggal Kunjungan -->
                  <div class="mb-3">
                    <label>Tanggal Kunjungan</label>
                    <select name="kunjungan_id" class="form-control" required>
                      <option value="">-- Pilih Tanggal Kunjungan --</option>
                      <?php foreach ($kunjungan as $k): ?>
                        <option value="<?= $k['id_kunjungan']; ?>">
                        <?= $k['tgl_kunjungan']; ?>
                      </option>
                      <?php endforeach; ?>
                    </select>
                </div>

                  <!-- Tanggal Ukuran -->
                  <div class="mb-3">
                    <label>Tanggal Ukur</label>
                    <input type="date" name="tgl_ukur" class="form-control" required>
                  </div>

                  <!-- Berat Badan -->
                  <div class="mb-3">
                    <label>Berat Badan Lahir (kg)</label>
                    <input type="number" step="0.01" min="0" name="bb" class="form-control" placeholder="Masukkan Berat Badan Lahir">
                  </div>

                  <!-- Tinggi Badan -->
                  <div class="mb-3">
                    <label>Tinggi Badan Lahir (cm)</label>
                    <input type="number" step="0.01" min="0" name="tb" class="form-control" placeholder="Masukkan Tinggi Badan Lahir">
                  </div>

                  <!-- Lingkar kepala -->
                  <div class="mb-3">
                    <label>Lingkar Kepala (cm)</label>
                    <input type="number" step="0.01" min="0" name="lk" class="form-control" placeholder="Masukkan Lingkar Kepala">
                  </div>

                  <!-- Vaksin -->
                  <div class="mb-3">
                    <label>Vaksin</label>
                    <input type="text" name="vaksin" class="form-control" required>
                  </div>

                  <!-- Status Gizi -->
                  <div class="mb-3">
                    <label>Status Gizi</label>
                    <select name="status_gizi" class="form-control" required>
                      <option value="">-- Pilih Status Gizi--</option>  
                      <option value="Gizi Baik">Gizi Baik</option>
                      <option value="Gizi Seimbang">Gizi Seimbang</option>
                      <option value="Gizi Kurang">Gizi Kurang</option>
                      <option value="Gizi Buruk">Gizi Buruk</option>
                    </select>
                  </div>

                  <a href="<?= base_url('kunjungan'); ?>" class="btn btn-danger">Kembali</a>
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
