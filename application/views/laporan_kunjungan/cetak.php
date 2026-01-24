<?php
date_default_timezone_set('Asia/Jakarta');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kunjungan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header p {
            margin: 2px 0;
            font-size: 12px;
        }

        .line {
            border-bottom: 2px solid #000;
            margin: 8px 0 15px 0;
        }

        /* META */
        .meta {
            margin-bottom: 10px;
            font-size: 11px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table th {
            background-color: #f2f2f2;
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            font-size: 12px;
        }

        table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
        }

        .text-center {
            text-align: center;
        }

        /* FOOTER */
        .footer {
            margin-top: 30px;
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h2>Laporan Kunjungan</h2>
        <p>Sistem Informasi Pelayanan</p>
    </div>

    <div class="line"></div>

    <!-- META INFO -->
    <div class="meta">
        <strong>Tanggal Cetak :</strong>
        <?= date('d-m-Y H:i'); ?> WIB
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Anak</th>
                <th width="20%">Tanggal Kunjungan</th>
                <th width="25%">Fasilitas</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($laporan)) : ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td class="text-center">
                        <?= date('d-m-Y', strtotime($row['tgl_kunjungan'])); ?>
                    </td>
                    <td><?= $row['fasilitas']; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4" class="text-center">Data tidak tersedia</td>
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
