<!--begin::App Content-->
        
<div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <br>
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">[ <a href="dashboard.php?menu=addpembayaran"> Tambah</a> ]</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th style="width: 10px">Id</th>
                          <th>Nama Penyewa</th>
                          <th>Bulan</th>
                          <th>Tahun</th>
                          <th>Tanggal Bayar</th>
                          <th>Jumlah</th>
                          <th>Status</th>                       
                          <th> Aksi </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        include "koneksi.php";
                        
                        $sql = mysqli_query($koneksi,"SELECT * FROM tbl_pembayaran");
                        while($data = mysqli_fetch_array($sql)){
                        ?>
                        <tr class="align-middle">
                          <td><?=$data['id']?></td>
                          <td><?=$data['nama']?></td>
                          <td><?=$data['bulan']?></td>
                          <td><?=$data['tahun']?></td>
                          <td><?=$data['tgl_bayar']?></td>
                          <td>Rp <?= number_format($data['jumlah']) ?></td>
                          <td><?=$data['status']?></td>
                          <td><a href="form/pembayaran/hapus.php?id=<?=$data['id']?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a> | <a href="dashboard.php?menu=editpembayaran&id=<?=$data['id']?>">Edit</a></td>
                        </tr>
                        <?php }?>
                      </tbody>
                    </table>
                  </div>
                
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->