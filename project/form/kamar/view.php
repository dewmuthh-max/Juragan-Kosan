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
                    <h3 class="card-title">[ <a href="dashboard.php?menu=addkamar"> Tambah</a> ]</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th style="width: 10px">No</th>
                          <th>Nomor Kamar</th>
                          <th>Harga</th>
                          <th>Status Kamar</th>
                          <th> Aksi </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        include "koneksi.php";
                        $no = 1;
                        $sql = mysqli_query($koneksi,"SELECT * FROM tbl_kamar");
                        while($data = mysqli_fetch_array($sql)){
                        ?>
                        <tr class="align-middle">
                          <td><?=$no;?></td>
                          <td><?=$data['nomor_kamar']?></td>
                          <td>Rp <?= number_format($data['harga']) ?></td>
                          <td><?=$data['status']?></td>
                          <td><a href="form/kamar/hapus.php?nomor_kamar=<?=$data['nomor_kamar']?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a> | <a href="dashboard.php?menu=editkamar&nomor_kamar=<?=$data['nomor_kamar']?>">Edit</a></td>
                        </tr>
                        <?php $no++; }?>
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