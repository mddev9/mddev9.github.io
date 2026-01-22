<!doctype html>
<?php include 'koneksi.php'; ?>
<html lang="en" manifest="js/cache.manifest">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Tamansari</title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="This is an example dashboard created using build-in elements and components.">
    <meta name="msapplication-tap-highlight" content="no">
    <link href="main.css" rel="stylesheet">
    <link href="assets/css/bootstrap-responsive.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- FORM -->
    <div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header">
      <?php include "navigation.php" ?>
        <div class="app-main">
          <?php include "sidebar.php" ?>
            <div class="app-main__outer">
                <div class="app-main__inner">
                  <div class="app-page-title">
                      <div class="page-title-wrapper">
                          <div class="page-title-heading">
                              <div>Upload Surat
                                  <div class="page-title-subheading">Sistem Infomasi Pengarsipan Surat Desa Tamansari
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                    <form class="" action="proses_upload.php" method="post" enctype="multipart/form-data">
                      <div class="row">
                        <div class="col-md-12">
                          <a href="list_upload.php" class="btn btn-info">List Surat</a><p></p>
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                    <h5 class="card-title">Upload Surat</h5>
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Jenis Surat</label>
                                        <select class="form-control" id="exampleFormControlSelect1" name="surat">
                                            <option>Pilih Jenis Surat</option>
                                              <option value="Surat Tidak Mampu">Surat Tidak Mampu</option>
                                              <option value="Surat Usaha">Surat Usaha</option>
                                              <option value="Surat Domisili">Surat Domisili</option>
                                              <option value="Surat Pindah">Surat Pindah</option>
                                              <option value="Surat SKCK">Surat SKCK</option>
                                              <option value="Surat SKM">Surat SKM</option>
                                              <option value="Surat Keramaian">Surat Keramaian</option>
                                              <option value="Surat BKM Sekolah">Surat BKM Sekolah</option>
                                        </select>
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nama</label>
                                        <input name="nama" placeholder="Masukkan Nama" type="text" class="form-control" required>
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Tanggal</label>
                                        <input name="tgl" type="date" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Alamat</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                            name="alamat" type="text"></textarea>
                                    </div>
                                      <div class="form-group">
                                        <label for="">File Surat</label>
                                        <input type="file" name="file" class="form-control">
                                      </div>
                                      <div class="form-group">
                                          <label for="exampleFormControlSelect1">Status</label>
                                          <select class="form-control" id="exampleFormControlSelect1" name="status">
                                              <option value="Belum Terverifikasi">Belum Terverifikasi</option>
                                              <option value="Telah Terverifikasi" disabled>Telah Terverifikasi</option>
                                          </select>
                                      </div>
                                    <button class="mt-1 btn btn-success">Kirim</button>
                                </div>
                            </div>
                        </div>
                    </div>
                  </form>
                </div>
            </div>

        </div>
    </div>
    <!-- END of FORM -->

    <script type="text/javascript" src="assets/scripts/main.js"></script>
    <script src="assets/js/jquery-1.8.3.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/script-surat/date.js"></script>
    <script src="assets/script-surat/sktm.js"></script>
    <script src="variabel.js"></script>

</body>

</html>
