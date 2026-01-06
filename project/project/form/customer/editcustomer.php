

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
                    <div class="card-title">Form Edit Data Customer</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <?php
                    include "koneksi.php";
                    $kode = $_GET['kode'];
                    $sql = mysqli_query($koneksi,"SELECT * FROM tbl_customer where kode='$kode'");
                    $data = mysqli_fetch_array($sql);
                    ?>
                  <form method="post" action="form/customer/simpan_editcustomer.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Kode Customer</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['kode']?>" class="form-control" id="inputEmail3" name="txtKodecustomer" readonly />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Nama Customer</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['nama']?>" class="form-control" id="inputPassword3" name="txtNamacustomer" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Alamat</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['alamat']?>" class="form-control" id="inputPassword3" name="txtAlamat" />
                        </div>
                      </div>

                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Telp</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['telp']?>" class="form-control" id="inputPassword3" name="txtTelp" />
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