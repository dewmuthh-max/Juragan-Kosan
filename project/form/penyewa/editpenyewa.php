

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
                    <div class="card-title">Form Edit Data Penyewa</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <?php
                    include "koneksi.php";
                    $nama = $_GET['nama'];
                    $sql = mysqli_query($koneksi,"SELECT * FROM tbl_penyewa where nama='$nama'");
                    $data = mysqli_fetch_array($sql);
                    ?>
                  <form method="post" action="form/penyewa/simpan_editpenyewa.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Nama Penyewa</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['nama']?>" class="form-control" id="inputEmail3" name="txtNama" readonly />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Telp</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['telp']?>" class="form-control" id="inputPassword3" name="txtTelp" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Pekerjaan</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['pekerjaan']?>" class="form-control" id="inputPassword3" name="txtPekerjaan" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Tgl Masuk</label>
                        <div class="col-sm-8">
                          <input type="date"  value="<?=$data['tgl_masuk']?>" class="form-control" id="inputPassword3" name="txtTglmasuk" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Nomor Kamar</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['nomor_kamar']?>" class="form-control" id="inputPassword3" name="txtNomorkamar" />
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