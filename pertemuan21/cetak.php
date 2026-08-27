<?php
require_once __DIR__ . '/vendor/autoload.php';
require 'functions.php';

$mahasiswa = query("SELECT * FROM mahasiswa");

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_top' => 15,
    'margin_bottom' => 15,
    'margin_left' => 15,
    'margin_right' => 15
]);

// Path ke logo instansi/kampus (Sesuaikan nama/path file logo Anda)
$logoPath = __DIR__ . '/img/logo.png'; 

$html = '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <style>
        body {
            font-family: sans-serif;
            color: #1f2937;
        }
        
        /* Header / Kop Surat */
        .header-container {
            width: 100%;
            border-bottom: 3px double #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header-table {
            width: 100%;
            border: none;
        }
        .header-logo {
            width: 70px;
            height: auto;
        }
        .header-title {
            text-align: center;
        }
        .header-title h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #1e3a8a;
        }
        .header-title p {
            margin: 3px 0 0 0;
            font-size: 11px;
            color: #4b5563;
        }

        /* Tabel Data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        table.data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            padding: 9px 8px;
            border: 1px solid #1e3a8a;
        }
        table.data-table td {
            padding: 8px;
            border: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        .text-center {
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Gambar Mahasiswa */
        .img-mhs {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <!-- Header / Kop Dokumen -->
    <div class="header-container">
        <table class="header-table">
            <tr>';

if (file_exists($logoPath)) {
    $html .= '
                <td width="15%" class="text-center">
                    <img src="' . $logoPath . '" class="header-logo">
                </td>';
}

$html .= '
                <td class="header-title">
                    <h2>Laporan Data Mahasiswa</h2>
                    <p>Sistem Informasi Akademik Perguruan Tinggi</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Tabel Data Mahasiswa -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" width="6%">No</th>
                <th class="text-center" width="12%">Foto</th>
                <th width="18%">NRP</th>
                <th width="26%">Nama Lengkap</th>
                <th width="24%">Email</th>
                <th width="14%">Jurusan</th>
            </tr>
        </thead>
        <tbody>';

        $i = 1;
        foreach ($mahasiswa as $row) {
            $imgPath = __DIR__ . '/img/' . $row["gambar"];
            
            // Cek ketersediaan file gambar
            if (!file_exists($imgPath) || empty($row["gambar"])) {
                $imgPath = __DIR__ . '/img/default.png'; // Fallback jika tidak ada gambar
            }

            $html .= '<tr>
                <td class="text-center">' . $i++ . '</td>
                <td class="text-center">
                    <img src="' . $imgPath . '" class="img-mhs">
                </td>
                <td>' . htmlspecialchars($row["nrp"]) . '</td>
                <td>' . htmlspecialchars($row["nama"]) . '</td>
                <td>' . htmlspecialchars($row["email"]) . '</td>
                <td>' . htmlspecialchars($row["jurusan"]) . '</td>
            </tr>';
        }

$html .= '</tbody>
    </table>

</body>
</html>';

$mpdf->WriteHTML($html);
$mpdf->Output('daftar-mahasiswa.pdf', \Mpdf\Output\Destination::INLINE);