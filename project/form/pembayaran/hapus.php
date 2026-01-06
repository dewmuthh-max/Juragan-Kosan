<?php
include "../../koneksi.php";
$id = $_GET['id'];
$sql = mysqli_query($koneksi,"DELETE FROM tbl_pembayaran WHERE id = '$id'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=pembayaran');
}else{
    echo "Data gagal dihapus";
}
?>