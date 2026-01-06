<?php
include "../../koneksi.php";
$id = $_POST['txtId'];
$tanggal = $_POST['txtTanggal'];
$kode_barang = $_POST['txtKodebarang'];
$kode_customer = $_POST['txtKodecustomer'];
$jumlah = $_POST['txtJumlah'];
$sql = mysqli_query($koneksi,"INSERT INTO tbl_transaksi values('$id','$tanggal','$kode_barang','$kode_customer','$jumlah')");
if($sql){
    header('location:./../../../project/dashboard.php?menu=transaksi');
}
