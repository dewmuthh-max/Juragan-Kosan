<?php
include "../../koneksi.php";
$nama = $_GET['nama'];
$sql = mysqli_query($koneksi,"DELETE FROM tbl_penyewa WHERE nama = '$nama'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=penyewa');
}else{
    echo "Data gagal dihapus";
}
?>