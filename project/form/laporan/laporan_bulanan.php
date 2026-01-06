<?php
include "koneksi.php";
?>

<div class="app-content">
  <div class="container-fluid">
    <br>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Laporan Bulanan: <b>Desember 2025</b></h5>
        <a href="form/laporan/laporan_bulanan_cetak.php" class="btn btn-success">Cetak</a>
      </div>

      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>No Kamar</th>
              <th>Harga / Bulan</th>
              <th>Status</th>
              <th>Tgl Bayar</th>
            </tr>
          </thead>
          <tbody>

<?php
$no = 1;

$sql = mysqli_query($koneksi, "
SELECT 
    p.nama,
    p.nomor_kamar,
    k.harga,
    pb.status,
    pb.tgl_bayar
FROM tbl_penyewa p
JOIN tbl_kamar k 
    ON p.nomor_kamar = k.nomor_kamar
LEFT JOIN tbl_pembayaran pb 
    ON p.nama = pb.nama
    AND pb.bulan = 'Desember'
    AND pb.tahun = '2025'
ORDER BY p.nama ASC
");

if (!$sql) {
    die('QUERY ERROR: ' . mysqli_error($koneksi));
}

while ($data = mysqli_fetch_assoc($sql)) {

  if ($data['status'] == 'Lunas') {
    $status = '<span class="badge bg-success">Lunas</span>';
  } else {
    $status = '<span class="badge bg-danger">Belum Bayar</span>';
  }
?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $data['nama'] ?></td>
  <td><?= $data['nomor_kamar'] ?></td>
  <td>Rp <?= number_format($data['harga']) ?></td>
  <td><?= $status ?></td>
  <td><?= $data['tgl_bayar'] ? $data['tgl_bayar'] : '-' ?></td>
</tr>
<?php } ?>

          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
