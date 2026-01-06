<?php
include "../../koneksi.php";
$id = $_POST['txtId'];
$tanggal = $_POST['txtTanggal'];
$kode_barang = $_POST['txtKodebarang'];
$kode_customer = $_POST['txtKodecustomer'];
$jumlah = $_POST['txtJumlah'];

$sql = mysqli_query($koneksi,"UPDATE tbl_transaksi SET tanggal = '$tanggal', kode_barang = '$kode_barang', kode_customer = '$kode_customer', jumlah = '$jumlah' WHERE id = '$id'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=transaksi');
}
