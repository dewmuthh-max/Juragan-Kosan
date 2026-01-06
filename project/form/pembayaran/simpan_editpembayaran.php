<?php
include "../../koneksi.php";
$id = $_POST['txtId'];
$tgl_bayar = $_POST['txtTglbayar'];
$nama = $_POST['txtNama'];
$bulan = $_POST['txtBulan'];
$tahun = $_POST['txtTahun'];
$jumlah = $_POST['txtJumlah'];
$status = $_POST['txtStatus'];

$sql = mysqli_query($koneksi,"UPDATE tbl_pembayaran SET tgl_bayar = '$tgl_bayar', nama = '$nama', bulan = '$bulan', tahun = '$tahun', jumlah = '$jumlah', status = '$status' WHERE id = '$id'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=pembayaran');
}
