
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
                    <div class="card-title">Form Input Data Pembayaran</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="post" action="form/pembayaran/simpan_pembayaran.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Nama Penyewa</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtNama" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Bulan</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtBulan" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Tahun</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtTahun" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Tanggal Bayar</label>
                        <div class="col-sm-8">
                          <input type="date" class="form-control" id="inputEmail3" name="txtTglbayar" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputjumlah" class="col-sm-4 col-form-label">Jumlah</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputjumlah" name="txtJumlah" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Status Pembayaran</label>
                        <div class="col-sm-8">
                          <select name="txtStatus" class="form-control" required>
  <option value="" selected>-- Pilih Status --</option>
  <option value="Belum Bayar">Belum Bayar</option>
  <option value="Lunas">Lunas</option>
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
