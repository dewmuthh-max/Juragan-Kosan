<?php
include "../../koneksi.php";
$id = $_POST['txtId'];
$nama = $_POST['txtNama'];
$bulan = $_POST['txtBulan'];
$tahun = $_POST['txtTahun'];
$tgl_bayar = $_POST['txtTglbayar'];
$jumlah = $_POST['txtJumlah'];
$status = $_POST['txtStatus'];
$sql = mysqli_query($koneksi,"INSERT INTO tbl_pembayaran values('$id','$nama','$bulan','$tahun','$tgl_bayar','$jumlah','$status')");
if($sql){
    header('location:./../../../project/dashboard.php?menu=pembayaran');
}
?>