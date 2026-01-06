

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
                    <div class="card-title">Form Edit Data Kamar</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <?php
                    include "koneksi.php";
                    $nomor_kamar = $_GET['nomor_kamar'];
                    $sql = mysqli_query($koneksi,"SELECT * FROM tbl_kamar where nomor_kamar='$nomor_kamar'");
                    $data = mysqli_fetch_array($sql);
                    ?>
                  <form method="post" action="form/kamar/simpan_editkamar.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Nomor Kamar</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['nomor_kamar']?>" class="form-control" id="inputEmail3" name="txtNomorkamar" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Harga</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['harga']?>" class="form-control" id="inputPassword3" name="txtHarga" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Status Kamar</label>
                        <div class="col-sm-8">
                          <select name="txtStatus" class="form-control">
                            <option value="Kosong" <?=($data['status']=="Kosong") ? "selected" : "" ?>>Kosong</option>
                            <option value="Terisi" <?=($data['status']=="Terisi") ? "selected" : "" ?>>Terisi</option>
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