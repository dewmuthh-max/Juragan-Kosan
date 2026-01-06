

        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row g-4">
              <!--begin::Col-->
              <div class="col-18">
               
              </div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-md-8">

                <!--begin::Horizontal Form-->
                <div class="card card-warning card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header">
                    <div class="card-title">Form Edit Data Pembayaran</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <?php
                    include "koneksi.php";
                    $id = $_GET['id'];
                    $sql = mysqli_query($koneksi,"SELECT * FROM tbl_pembayaran where id ='$id'");
                    $data = mysqli_fetch_array($sql);
                    ?>
                  <form method="post" action="form/pembayaran/simpan_editpembayaran.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Id</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['id']?>" class="form-control" id="inputEmail3" name="txtId" readonly />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Nama</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['nama']?>" class="form-control" id="inputEmail3" name="txtNama" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Bulan</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['bulan']?>" class="form-control" id="inputEmail3" name="txtBulan" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Tahun</label>
                        <div class="col-sm-8">
                          <input type="text" value="<?=$data['tahun']?>" class="form-control" id="inputEmail3" name="txtTahun" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Tanggal Bayar</label>
                        <div class="col-sm-8">
                          <input type="date" value="<?=$data['tgl_bayar']?>" class="form-control" id="inputEmail3" name="txtTglbayar" />
                        </div>   
                      </div>                  
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Jumlah</label>
                        <div class="col-sm-8">
                          <input type="text"  value="<?=$data['jumlah']?>" class="form-control" id="inputEmail3" name="txtJumlah" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">Status Bayar</label>
                        <div class="col-sm-8">
                          <select name="txtStatus" class="form-control">
                            <option value="Belum Bayar" <?=($data['status']=="Belum Bayar") ? "selected" : "" ?>>Belum Bayar</option>
                            <option value="Lunas" <?=($data['status']=="Lunas") ? "selected" : "" ?>>Lunas</option>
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