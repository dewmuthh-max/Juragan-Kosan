<?php
include "../../koneksi.php";
$id = $_GET['id'];
$sql = mysqli_query($koneksi,"DELETE FROM tbl_transaksi WHERE id = '$id'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=transaksi');
}else{
    echo "Data gagal dihapus";
}
?>