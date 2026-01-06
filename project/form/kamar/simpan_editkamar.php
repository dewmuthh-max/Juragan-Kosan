<?php
include "../../koneksi.php";
$nomor_kamar = $_POST['txtNomorkamar'];
$harga = $_POST['txtHarga'];
$status = $_POST['txtStatus'];

$sql = mysqli_query($koneksi,"UPDATE tbl_kamar SET harga = '$harga', status = '$status' WHERE nomor_kamar = '$nomor_kamar'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=kamar');
}
