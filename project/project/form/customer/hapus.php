<?php
include "../../koneksi.php";
$kode = $_GET['kode'];
$sql = mysqli_query($koneksi,"DELETE FROM tbl_customer WHERE kode = '$kode'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=customer');
}else{
    echo "Data gagal dihapus";
}
?>