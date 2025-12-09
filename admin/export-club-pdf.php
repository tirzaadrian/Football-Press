<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

include '../koneksi.php';

// Include Dompdf manual (alternatif jika composer tidak bekerja)
require_once '../dompdf/autoload.inc.php'; // Download manual dompdf

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$query = mysqli_query($koneksi, "SELECT * FROM tb_klub ORDER BY nama_klub");

$html = '<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>DATA KLUB - FOOTBALL PRESS</h1>
        <p>Dicetak pada: ' . date('d-m-Y H:i:s') . '</p>
        <hr>
    </div>';

$html .= '<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Klub</th>
            <th>Negara</th>
            <th>Liga</th>
        </tr>
    </thead>
    <tbody>';

$no = 1;
while($klub = mysqli_fetch_array($query)) {
    $html .= "<tr>
        <td>" . $no . "</td>
        <td>" . $klub['nama_klub'] . "</td>
        <td>" . $klub['negara'] . "</td>
        <td>" . $klub['liga'] . "</td>
    </tr>";
    $no++;
}

$html .= '</tbody>
</table>

<div class="footer">
    <hr>
    <p>Football Press Admin System &copy; ' . date('Y') . '</p>
</div>

</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('data-klub-football-press-' . date('Y-m-d') . '.pdf', array("Attachment" => true));
?>