<?php
include "../../koneksi.php";
$kode = $_POST['txtKodecustomer'];
$nama = $_POST['txtNamacustomer'];
$alamat = $_POST['txtAlamat'];
$telp = $_POST['txtTelp'];
$sql = mysqli_query($koneksi,"INSERT INTO tbl_customer values('$kode','$nama','$alamat','$telp')");
if($sql){
    header('location:./../../../project/dashboard.php?menu=customer');
}
