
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
                    <div class="card-title">Form Input Data Kamar</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="post" action="form/kamar/simpan_kamar.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Nomor Kamar</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtNomorkamar" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Harga</label>
                        <div class="col-sm-8">
                          <input type="number" class="form-control" id="inputPassword3" name="txtHarga" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Status Kamar</label>
                        <div class="col-sm-8">
                          <select name="txtStatus" class="form-control" required>
                            <option value=""selected>-- Pilih Status --</option>
                            <option value="Kosong">Kosong</option>
                            <option value="Terisi">Terisi</option>
                          </select>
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
