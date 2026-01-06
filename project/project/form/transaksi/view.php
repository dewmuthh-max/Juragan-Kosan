<!--begin::App Content-->
        
<div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <br>
            <div class="row">
              <div class="col-md-8">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">[ <a href="dashboard.php?menu=addtransaksi"> Tambah</a> ]</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th style="width: 10px">Id</th>
                          <th>Tanggal</th>
                          <th>Kode Barang</th>
                          <th>Kode Customer</th>
                          <th style="width: 40px">Jumlah</th>
                          <th> Aksi </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        include "koneksi.php";
                        
                        $sql = mysqli_query($koneksi,"SELECT * FROM tbl_transaksi");
                        while($data = mysqli_fetch_array($sql)){
                        ?>
                        <tr class="align-middle">
                          <td><?=$data['id']?></td>
                          <td><?=$data['tanggal']?></td>
                          <td><?=$data['kode_barang']?></td>
                          <td><?=$data['kode_customer']?></td>
                          <td><?=$data['jumlah']?></td>
                          <td><a href="form/transaksi/hapus.php?id=<?=$data['id']?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a> | <a href="dashboard.php?menu=edittransaksi&id=<?=$data['id']?>">Edit</a></td>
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