  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Pengukuran</h1><br>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
              <li class="breadcrumb-item active">Pengukuran</li>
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
                <?php if($this->session->flashdata('message')) : ?>
                  <?= $this->session->flashdata('message') ?>
                <?php endif; ?>
                <a class="btn btn-outline-primary" href="<?php echo base_url('pengukuran/tambah'); ?>" role="button">Tambah Pengukuran</a>
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">ID_Ukur</th>
                        <th scope="col">Nama Anak</th>
                        <th scope="col">Nama Ayah</th>
                        <th scope="col">Nama Ibu</th>
                        <th scope="col">Tanggal Kunjungan</th>
                        <th scope="col">Tanggal Ukur</th>
                        <th scope="col">BB</th>
                        <th scope="col">TB</th>
                        <th scope="col">LK</th>
                        <th scope="col">Vaksin</th>
                        <th scope="col">Status Gizi</th>
                        <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no= 1;
                        foreach ($list_pengukuran as $p) : ?>
                                <tr>
                                    <th scope="row"><?= $no ?></th>
                                      <td><?= $p['nama_anak'] ?></td>
                                      <td><?= $p['nama_ayah'] ?></td>
                                      <td><?= $p['nama_ibu'] ?></td>  
                                      <td><?= $p['tgl_kunjungan'] ?></td>
                                      <td><?= $p['tgl_ukur'] ?></td>
                                      <td><?= $p['bb'] ?> Kg</td>
                                      <td><?= $p['tb'] ?> Cm</td>
                                      <td><?= $p['lk'] ?> Cm</td>
                                      <td><?= $p['vaksin'] ?></td>
                                      <td><?= $p['status_gizi'] ?></td>
                                    <td>
                                        <a href="<?= base_url('pengukuran/ubah/') ?><?= $p['id_ukur'] ?>"<span class="badge bg-success">Edit</span>
                                        </a> 
                                        <a href="<?= base_url('pengukuran/hapus/') ?><?= $p['id_ukur'] ?>"<span class="badge bg-danger">Hapus</span></a>
                                    </td>
                                </tr>
                        <?php $no++; endforeach; ?>
                    </tbody>
                    </table>
              </div>
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
