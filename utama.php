<?php
// Data aspirasi
 $data = [
    ['no' => 1, 'tanggal' => '11-09-2026', 'nis' => '00932', 'kategori' => 'Kebersihan', 'lokasi' => 'Lab RPL', 'keterangan' => 'Mohon tempat sampah diletakkan di samping', 'status' => 'Diproses'],
    ['no' => 2, 'tanggal' => '01-02-2026', 'nis' => '2376', 'kategori' => 'Fasilitas', 'lokasi' => 'Perpustakaan', 'keterangan' => 'Kursi rusak perlu perbaikan', 'status' => 'Selesai'],
    ['no' => 3, 'tanggal' => '99-04-2026', 'nis' => '1154', 'kategori' => 'Fasilitas', 'lokasi' => 'Kantin', 'keterangan' => 'Wastafel pecah menjadi parit', 'status' => 'Diproses']
];

// Cek jika ada request detail
 $detail = null;
if (isset($_GET['detail'])) {
    $idx = $_GET['detail'];
    if (isset($data[$idx])) {
        $detail = $data[$idx];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Aspirasi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: Arial, sans-serif;
            background: #f0f7f4;
            color: #2d4a3e;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: #3d7a5a;
            margin-bottom: 25px;
            font-size: 28px;
        }

        /* Tabel */
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(61, 122, 90, 0.1);
        }

        th {
            background: #5a9a7a;
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e0f0e8;
            font-size: 13px;
        }

        tr:hover {
            background: #f5faf7;
        }

        /* Status */
        .status {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
        }

        .diproses {
            background: #fff3cd;
            color: #856404;
        }

        .selesai {
            background: #d4edda;
            color: #155724;
        }

        /* Tombol Detail */
        .btn-detail {
            background: #5a9a7a;
            color: white;
            padding: 6px 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-detail:hover {
            background: #3d7a5a;
        }

        /* Modal */
        .modal-bg {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal {
            background: white;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            overflow: hidden;
        }

        .modal-head {
            background: #5a9a7a;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-head h2 {
            font-size: 18px;
        }

        .btn-close {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .modal-body {
            padding: 20px;
        }

        .row {
            margin-bottom: 12px;
        }

        .label {
            font-size: 11px;
            color: #7a9a8a;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .value {
            font-weight: bold;
            color: #2d4a3e;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>DATA ASPIRASI</h1>
    
    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $i => $row): ?>
            <tr>
                <td><?= $row['no'] ?></td>
                <td><?= $row['tanggal'] ?></td>
                <td><?= $row['nis'] ?></td>
                <td><?= $row['kategori'] ?></td>
                <td><?= $row['lokasi'] ?></td>
                <td><?= $row['keterangan'] ?></td>
                <td>
                    <span class="status <?= strtolower($row['status']) ?>">
                        <?= $row['status'] ?>
                    </span>
                </td>
                <td>
                    <a href="?detail=<?= $i ?>" class="btn-detail">Detail</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Detail -->
<?php if ($detail): ?>
<div class="modal-bg" onclick="window.location='?'">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-head">
            <h2>Detail Aspirasi</h2>
            <button class="btn-close" onclick="window.location='?'">&times;</button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="label">Tanggal</div>
                <div class="value"><?= $detail['tanggal'] ?></div>
            </div>
            <div class="row">
                <div class="label">NIS</div>
                <div class="value"><?= $detail['nis'] ?></div>
            </div>
            <div class="row">
                <div class="label">Kategori</div>
                <div class="value"><?= $detail['kategori'] ?></div>
            </div>
            <div class="row">
                <div class="label">Lokasi</div>
                <div class="value"><?= $detail['lokasi'] ?></div>
            </div>
            <div class="row">
                <div class="label">Keterangan</div>
                <div class="value"><?= $detail['keterangan'] ?></div>
            </div>
            <div class="row">
                <div class="label">Status</div>
                <div class="value">
                    <span class="status <?= strtolower($detail['status']) ?>">
                        <?= $detail['status'] ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

</body>
</html>