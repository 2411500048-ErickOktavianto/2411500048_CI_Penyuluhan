<?php
date_default_timezone_set('Asia/Jakarta');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengukuran</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
        }
        .header {
            text-align: center;
            margin-bottom: 5px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .line {
            border-bottom: 2px solid #000;
            margin: 8px 0 10px 0;
        }
        .meta {
            font-size: 10px;
            margin-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px;
        }
        th {
            background: #f2f2f2;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 15px;
            font-size: 10px;
            text-align: right;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h2>Laporan Pengukuran Anak</h2>
    <p>Sistem Informasi Pelayanan</p>
</div>

<div class="line"></div>

<!-- META -->
<div class="meta">
    <strong>Tanggal Cetak:</strong> <?= date('d-m-Y H:i'); ?> WIB
</div>

<!-- TABLE -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Anak</th>
            <th>Nama Ayah</th>
            <th>Nama Ibu</th>
            <th>Tgl Kunjungan</th>
            <th>Tgl Ukur</th>
            <th>BB (Kg)</th>
            <th>TB (Cm)</th>
            <th>LK (Cm)</th>
            <th>Vaksin</th>
            <th>Status Gizi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($laporan)) : ?>
            <?php $no = 1; foreach ($laporan as $row): ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= $row['nama_anak']; ?></td>
                <td><?= $row['nama_ayah']; ?></td>
                <td><?= $row['nama_ibu']; ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row['tgl_kunjungan'])); ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row['tgl_ukur'])); ?></td>
                <td class="text-center"><?= $row['bb']; ?></td>
                <td class="text-center"><?= $row['tb']; ?></td>
                <td class="text-center"><?= $row['lk']; ?></td>
                <td class="text-center"><?= $row['vaksin']; ?></td>
                <td class="text-center"><?= $row['status_gizi']; ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="11" class="text-center">Data tidak tersedia</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- FOOTER -->
<div class="footer">
    Dicetak oleh sistem<br>
    <?= date('d-m-Y H:i'); ?> WIB
</div>

</body>
</html>
