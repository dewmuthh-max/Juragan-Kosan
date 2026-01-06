<?php
include("../../koneksi.php");
require('fpdf/fpdf.php');

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Bulanan', 0, 1, 'C');
$pdf->Cell(0, 10, 'JURAGAN KOSAN', 0, 1, 'C');

$pdf->Ln(3);

// Judul tabel
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(30, 10, 'Nama',1,0,'C',true);
$pdf->Cell(40, 10, 'Nomor Kamar',1,0,'C',true);
$pdf->Cell(30, 10, 'Harga',1,0,'C',true);
$pdf->Cell(40, 10, 'Status',1,0,'C',true);
$pdf->Cell(40, 10, 'Tgl Bayar',1,1,'C',true);

// Query
$query = mysqli_query($koneksi, "
    SELECT
        p.nama,
        p.nomor_kamar,
        k.harga,
        pb.status,
        pb.tgl_bayar
    FROM tbl_penyewa p
    JOIN tbl_kamar k 
        ON p.nomor_kamar = k.nomor_kamar
    LEFT JOIN tbl_pembayaran pb 
        ON p.nama = pb.nama
        AND pb.bulan = 'Desember'
        AND pb.tahun = '2025'
    ORDER BY p.nama ASC
");

$pdf->SetFont('Arial','',12);
$fill = false;

while($row = mysqli_fetch_assoc($query)) {

    // LOGIKA STATUS (INI YANG PENTING)
    if ($row['status'] == 'Lunas') {
        $status = 'Lunas';
        $tgl = $row['tgl_bayar'];
    } else {
        $status = 'Belum Bayar';
        $tgl = '-';
    }

    
    if ($fill) {
        $pdf->SetFillColor(255, 243, 205); 
    } else {
        $pdf->SetFillColor(255, 255, 255);  
    }

    $pdf->Cell(30,10,$row['nama'],1,0,'L',true);
    $pdf->Cell(40,10,$row['nomor_kamar'],1,0,'C',true);
    $pdf->Cell(30,10,'Rp '.number_format($row['harga']),1,0,'R',true);
    $pdf->Cell(40,10,$status,1,0,'C',true);
    $pdf->Cell(40,10,$tgl,1,1,'C',true);

    $fill = !$fill;
}

$pdf->Output();
?>
