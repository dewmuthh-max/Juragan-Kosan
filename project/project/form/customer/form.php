
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid"> <br>
            <!--begin::Row-->
            <div class="row g-4">
              <!--begin::Col-->
              
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-md-8">

                <!--begin::Horizontal Form-->
                <div class="card card-warning card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header">
                    <div class="card-title">Form Input Data Customer</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="post" action="form/customer/simpan_customer.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Kode Customer</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtKodecustomer" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Nama Customer</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputPassword3" name="txtNamacustomer" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Alamat</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputPassword3" name="txtAlamat" />
                        </div>
                      </div>

                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Telp</label>
                        <div class="col-sm-8">
                          <input type="number" class="form-control" id="inputPassword3" name="txtTelp" />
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
