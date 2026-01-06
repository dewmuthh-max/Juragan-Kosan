

        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row g-4">
              <!--begin::Col-->
              <div class="col-12">
               
              </div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-md-6">

                <!--begin::Horizontal Form-->
                <div class="card card-warning card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header">
                    <div class="card-title">Form Edit Data Transaksi</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <?php
                    include "koneksi.php";
                    $id = $_GET['id'];
                    $sql = mysqli_query($koneksi,"SELECT * FROM tbl_transaksi where id ='$id'");
                    $data = mysqli_fetch_array($sql);
                    ?>
                  <form method="post" action="form/transaksi/simpan_edittransaksi.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Id</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['id']?>" class="form-control" id="inputEmail3" name="txtId" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Tanggal</label>
                        <div class="col-sm-8">
                          <input type="date" value="<?=$data['tanggal']?>" class="form-control" id="inputEmail3" name="txtTanggal" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Kode Barang</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['kode_barang']?>" class="form-control" id="inputEmail3" name="txtKodebarang" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Kode Customer</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['kode_customer']?>" class="form-control" id="inputPassword3" name="txtKodecustomer" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputjumlah" class="col-sm-4 col-form-label">Jumlah</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['jumlah']?>" class="form-control" id="inputjumlah" name="txtJumlah" />
                        </div>
                      </div>

                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-warning">Save</button>
                      <button type="reset" class="btn float-end">Cancel</button>
                    </div>
                    <!--end::Footer-->
                  </form>
                  <!--end::Form-->
                </div>
                <!--end::Horizontal Form-->
            </div>
        </div>
    </div>
</div>