<?php
include("../../koneksi.php");
require('fpdf/fpdf.php');
// Membuat objek PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
// Header PDF
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Tunggakan Otomatis', 0, 1, 'C');
$pdf->Cell(0, 10, 'JURAGAN KOSAN', 0, 1, 'C');
// Isi PDF
// Isi PDF
$pdf->SetFont('Arial', 'B', 12);
 $pdf->SetFillColor(346, 346, 346); 
$pdf->Cell(40, 10, 'Nama',1,0,'C',true);
$pdf->Cell(40, 10, 'No Kamar',1,0,'C');
$pdf->Cell(50, 10, 'Harga',1,0,'C');
$pdf->Cell(60, 10, 'Lama Tunggakan',1,0,'C');

$pdf->Ln();
$query = mysqli_query($koneksi, "SELECT 
        p.nama,
        k.nomor_kamar,
        k.harga,
        IFNULL(
            TIMESTAMPDIFF(
                MONTH,
                MAX(pb.tgl_bayar),
                CURDATE()
            ),
            TIMESTAMPDIFF(
                MONTH,
                p.tgl_masuk,
                CURDATE()
            )
        ) AS lama_tunggakan
    FROM tbl_penyewa p
    JOIN tbl_kamar k 
        ON p.nomor_kamar = k.nomor_kamar
    LEFT JOIN tbl_pembayaran pb 
        ON p.nama = pb.nama
    GROUP BY p.nama, k.nomor_kamar, k.harga, p.tgl_masuk
    HAVING lama_tunggakan > 0
");
$pdf->SetFont('Arial','',12);
$fill = false;

while($row = mysqli_fetch_assoc($query)) {
    if ($fill) {
        $pdf->SetFillColor(255, 243, 205); 
    } else {
        $pdf->SetFillColor(255, 255, 255);  
    }

    $pdf->Cell(40,10,$row['nama'],1,0,'',true);
    $pdf->Cell(40,10,$row['nomor_kamar'],1,0,'',true);
    $pdf->Cell(50,10,'Rp '.number_format($row['harga']),1,0,'C',true);
    $pdf->Cell(60,10,$row['lama_tunggakan'].' Bulan',1,0,'C',true);

    $pdf->Ln();
    
    $fill = !$fill;
}
$pdf->Ln(0);

$pdf->Output();
?>
