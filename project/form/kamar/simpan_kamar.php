<?php
include "../../koneksi.php";
$nomor_kamar = $_POST['txtNomorkamar'];
$harga = $_POST['txtHarga'];
$status = $_POST['txtStatus'];
$sql = mysqli_query($koneksi,"INSERT INTO tbl_kamar values('$nomor_kamar','$harga','$status')");
if($sql){
    header('location:./../../../project/dashboard.php?menu=kamar');
}
