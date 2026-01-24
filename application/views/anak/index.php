  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Anak</h1><br>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
              <li class="breadcrumb-item active">Anak</li>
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
              <div class="card-body table-responsive">
                <?php if($this->session->flashdata('message')) : ?>
                  <?= $this->session->flashdata('message') ?>
                <?php endif; ?>
                <a class="btn btn-outline-primary" href="<?php echo base_url('anak/tambah'); ?>" role="button">Tambah Data</a>
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">ID_Anak</th>
                        <th scope="col">Nama Ibu</th>
                        <th scope="col">Nama Ayah</th>
                        <th scope="col">Nama Anak</th>
                        <th scope="col">NIK</th>
                        <th scope="col">Jenis Kelamin</th>
                        <th scope="col">BB (Kg)</th>
                        <th scope="col">TL</th>
                        <th scope="col">TB</th>
                        <th scope="col">Golongan Darah</th>
                        <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no= 1;
                        foreach ($list_anak as $anak) : ?>
                                <tr>
                                    <th scope="row"><?= $no ?></th>
                                    <td><?= $anak['nama_ibu'] ?></td>
                                    <td><?= $anak['nama_ayah'] ?></td>
                                    <td><?= $anak['nama'] ?></td>
                                    <td><?= $anak['nik'] ?></td>
                                    <td><?= $anak['jk'] ?></td>
                                    <td><?= $anak['bb_lahir'] ?></td>
                                    <td><?= $anak['tgl_lahir'] ?></td>
                                    <td><?= $anak['tb_lahir'] ?></td>
                                    <td><?= $anak['goldar'] ?></td>
                                    <td>
                                        <a href="<?= base_url('anak/ubah/') ?><?= $anak['id_anak'] ?>"<span class="badge bg-success">Edit</span>
                                        </a> 
                                        <a href="<?= base_url('anak/hapus/') ?><?= $anak['id_anak'] ?>"<span class="badge bg-danger">Hapus</span></a>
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
