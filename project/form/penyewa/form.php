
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
                    <div class="card-title">Form Input Data Penyewa</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="post" action="form/penyewa/simpan_penyewa.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Nama</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtNama" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Telp</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtTelp" />
                        </div>
                      </div>                   
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Pekerjaan</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtPekerjaan" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Tgl Masuk</label>
                        <div class="col-sm-8">
                          <input type="date" class="form-control" id="inputPassword3" name="txtTglmasuk" />
                        </div>
                      </div>
                      <div class="row mb-3">
  <label class="col-sm-4 col-form-label">Nomor Kamar</label>
  <div class="col-sm-8">
    <select name="txtNomorkamar" class="form-control" required>
      <option value="">-- Pilih Kamar --</option>
      <?php
      include "koneksi.php";
      $kamar = mysqli_query($koneksi,"
        SELECT nomor_kamar 
        FROM tbl_kamar 
        WHERE status = 'Kosong'
      ");
      while($k = mysqli_fetch_array($kamar)){
      ?>
        <option value="<?= $k['nomor_kamar']; ?>">
          Kamar <?= $k['nomor_kamar']; ?>
        </option>
      <?php } ?>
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
