<!--begin::App Content-->
        
<div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <br>
            <div class="row">
              <div class="col-md-10">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">[ <a href="form/laporan/lap_customer_cetak.php"> Cetak</a> ]</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th style="width: 10px">No</th>
                          <th>Kode Customer</th>
                          <th>Nama Customer</th>
                          <th style="width: 80px">Alamat</th>
                          <th >Telp</th>
                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        include "koneksi.php";
                        $no = 1;
                        $sql = mysqli_query($koneksi,"SELECT * FROM tbl_customer");
                        while($data = mysqli_fetch_array($sql)){
                        ?>
                        <tr class="align-middle">
                          <td><?=$no;?></td>
                          <td><?=$data['kode']?></td>
                          <td><?=$data['nama']?></td>
                          <td><?=$data['alamat']?></td>
                          <td><?=$data['telp']?></td>
                          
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