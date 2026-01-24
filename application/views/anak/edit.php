<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Header -->
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Edit Data Anak</h1>
    </div>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="container-fluid">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Anak</h5>
          <br>
          <br>

          <form method="post">

          <!-- Orang Tua -->
          <div class="mb-3">
            <label>Orang Tua</label>
            <select name="ortu_id" class="form-control" required>
              <option value="">-- Pilih Orang Tua --</option>
              <?php foreach ($ortu as $o): ?>
                <option value="<?= $o['id_ortu']; ?>"
                  <?= ($o['id_ortu'] == $anak['ortu_id']) ? 'selected' : ''; ?>>
                  Nama Ayah : <?= $o['nama_ayah']; ?> - Nama Ibu : <?= $o['nama_ibu']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
            <!-- Nama Anak -->
            <div class="mb-3">
              <label>Nama Anak</label>
              <input type="text" name="nama" class="form-control"
                     value="<?= $anak['nama']; ?>" required>
            </div>

            <!-- NIK -->
            <div class="mb-3">
              <label>NIK</label>
              <input type="number" name="nik" class="form-control"
                     value="<?= $anak['nik']; ?>" required>
            </div>

            <!-- Jenis Kelamin -->
            <div class="mb-3">
              <label>Jenis Kelamin</label>
              <select name="jk" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki" <?= ($anak['jk']=='Laki-laki')?'selected':''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= ($anak['jk']=='Perempuan')?'selected':''; ?>>Perempuan</option>
              </select>
            </div>

            <!-- Tanggal Lahir -->
            <div class="mb-3">
              <label>Tanggal Lahir</label>
              <input type="date" name="tgl_lahir" class="form-control"
                     value="<?= $anak['tgl_lahir']; ?>" required>
            </div>

            <!-- Berat Badan -->
            <div class="mb-3">
              <label>Berat Badan Lahir</label>
              <input type="number" step="0.01" min="0" name="bb_lahir" class="form-control"
                     value="<?= $anak['bb_lahir']; ?>">
            </div>

            <!-- Tinggi Badan -->
            <div class="mb-3">
              <label>Tinggi Badan Lahir</label>
              <input type="number" name="tb_lahir" class="form-control"
                     value="<?= $anak['tb_lahir']; ?>">
            </div>

            <!-- Golongan Darah -->
            <div class="mb-3">
              <label>Golongan Darah</label>
              <select name="goldar" class="form-control">
                <?php foreach (['A','B','AB','O'] as $g): ?>
                  <option value="<?= $g; ?>" <?= ($anak['goldar']==$g)?'selected':''; ?>>
                    <?= $g; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <a href="<?= base_url('anak'); ?>" class="btn btn-danger">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

          </form>

        </div>
      </div>

    </div>
  </div>

</div>


<script>
document.getElementById('ortu_id').addEventListener('change', function () {
  const opt = this.options[this.selectedIndex];
  document.getElementById('nama_ayah').value = opt.dataset.ayah || '';
  document.getElementById('nama_ibu').value  = opt.dataset.ibu || '';
});
</script>
