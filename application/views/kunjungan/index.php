  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Kunjungan</h1><br>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
              <li class="breadcrumb-item active">Kunjungan</li>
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
                <a class="btn btn-outline-primary" href="<?php echo base_url('kunjungan/tambah'); ?>" role="button">Tambah Kunjungan</a>
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">ID_Kunjungan</th>
                        <th scope="col">Nama Anak</th>
                        <th scope="col">Tanggal Kunjungan</th>
                        <th scope="col">Fasilitas</th>
                        <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no= 1;
                        foreach ($list_kunjungan as $kunjungan) : ?>
                                <tr>
                                    <th scope="row"><?= $no ?></th>
                                      <td><?= $kunjungan['nama'] ?></td>
                                      <td><?= $kunjungan['tgl_kunjungan'] ?></td>
                                      <td><?= $kunjungan['fasilitas'] ?></td>
                                    <td>
                                        <a href="<?= base_url('kunjungan/ubah/') ?><?= $kunjungan['id_kunjungan'] ?>"<span class="badge bg-success">Edit</span>
                                        </a> 
                                        <a href="<?= base_url('kunjungan/hapus/') ?><?= $kunjungan['id_kunjungan'] ?>"<span class="badge bg-danger">Hapus</span></a>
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
