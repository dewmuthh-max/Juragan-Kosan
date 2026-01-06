<?php
include "../../koneksi.php";
$kode = $_POST['txtKodecustomer'];
$nama = $_POST['txtNamacustomer'];
$alamat = $_POST['txtAlamat'];
$telp = $_POST['txtTelp'];

$sql = mysqli_query($koneksi,"UPDATE tbl_customer SET nama = '$nama', alamat = '$alamat',telp='$telp' WHERE kode = '$kode'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=customer');
}
