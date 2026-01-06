<?php
include "../../koneksi.php";

$nama        = $_POST['txtNama'];
$telp        = $_POST['txtTelp'];
$pekerjaan   = $_POST['txtPekerjaan'];
$tgl_masuk   = $_POST['txtTglmasuk'];
$nomor_kamar = $_POST['txtNomorkamar'];

/* CEK STATUS KAMAR (ANTI DOBEL) */
$cek = mysqli_query($koneksi,"
  SELECT status
  FROM tbl_kamar 
  WHERE nomor_kamar='$nomor_kamar'
");
$k = mysqli_fetch_array($cek);

if($k['status'] != 'Kosong'){
  die("Kamar sudah terisi!");
}

/* INSERT PENYEWA */
$insert = mysqli_query($koneksi,"
  INSERT INTO tbl_penyewa
  (nama, telp, pekerjaan, tgl_masuk, nomor_kamar)
  VALUES
  ('$nama','$telp','$pekerjaan','$tgl_masuk','$nomor_kamar')
");

/* UPDATE STATUS KAMAR */
if($insert){
  mysqli_query($koneksi,"
    UPDATE tbl_kamar
    SET status='Terisi'
    WHERE nomor_kamar='$nomor_kamar'
  ");

  header("location:../../../project/dashboard.php?menu=penyewa");
} else {
  echo mysqli_error($koneksi);
}
