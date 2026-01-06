<!--begin::App Content-->
<div class="app-content">
  <!--begin::Container-->
  <div class="container-fluid">
    <br>
    <!--begin::Row-->
    <div class="row">
      <div class="col-md-10">
        <div class="card mb-4">
          <div class="card-header">
            <h3 class="card-title">
              <a href="form/laporan/tunggakan_otomatis_cetak.php" class="btn btn-success">Cetak</a>
            </h3>
          </div>

          <!-- /.card-header -->
          <div class="card-body">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th style="width:50px">No</th>
                  <th>Nama</th>
                  <th>No Kamar</th>
                  <th>Harga / Bulan</th>
                  <th>Lama Tunggakan</th>
                </tr>
              </thead>
              <tbody>
<?php
include "koneksi.php";
$no = 1;

$sql = mysqli_query($koneksi, "
    SELECT 
        p.nama,
        k.nomor_kamar,
        k.harga,
        IFNULL(
            TIMESTAMPDIFF(
                MONTH,
                MAX(pb.tgl_bayar),
                CURDATE()
            ),
            TIMESTAMPDIFF(
                MONTH,
                p.tgl_masuk,
                CURDATE()
            )
        ) AS lama_tunggakan
    FROM tbl_penyewa p
    JOIN tbl_kamar k 
        ON p.nomor_kamar = k.nomor_kamar
    LEFT JOIN tbl_pembayaran pb 
        ON p.nama = pb.nama
    GROUP BY p.nama, k.nomor_kamar, k.harga, p.tgl_masuk
    HAVING lama_tunggakan > 0
");

if (!$sql) {
    die("QUERY ERROR: " . mysqli_error($koneksi));
}

while ($data = mysqli_fetch_assoc($sql)) {
?>
<tr>
  <td><?= $no++; ?></td>
  <td><?= $data['nama']; ?></td>
  <td><?= $data['nomor_kamar']; ?></td>
  <td>Rp <?= number_format($data['harga']); ?></td>
  <td><?= $data['lama_tunggakan']; ?> Bulan</td>
</tr>
<?php } ?>

              </tbody>
            </table>
          </div>
          <!-- /.card-body -->

        </div>
        <!-- /.card -->
      </div>
    </div>
    <!--end::Row-->
  </div>
  <!--end::Container-->
</div>
<!--end::App Content-->
