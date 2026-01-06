<?php
include "../../koneksi.php";
$nomor_kamar = $_GET['nomor_kamar'];
$sql = mysqli_query($koneksi,"DELETE FROM tbl_kamar WHERE nomor_kamar = '$nomor_kamar'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=kamar');
}else{
    echo "Data gagal dihapus";
}
?>