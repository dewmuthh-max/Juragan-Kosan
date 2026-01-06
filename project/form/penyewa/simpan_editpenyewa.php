<?php
include "../../koneksi.php";
$nama = $_POST['txtNama'];
$telp = $_POST['txtTelp'];
$pekerjaan = $_POST['txtPekerjaan'];
$tgl_masuk = $_POST['txtTglmasuk'];
$nomor_kamar = $_POST['txtNomorkamar'];

$sql = mysqli_query($koneksi,"UPDATE tbl_penyewa SET telp='$telp', pekerjaan='$pekerjaan', tgl_masuk='$tgl_masuk', nomor_kamar='$nomor_kamar' WHERE nama = '$nama'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=penyewa');
}
