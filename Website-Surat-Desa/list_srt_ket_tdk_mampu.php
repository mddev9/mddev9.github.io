<!doctype html>
<html lang="en" manifest="js/cache.manifest">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamansari</title>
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
                                <div class="page-title-icon">
                                    <i class="pe-7s-car icon-gradient bg-mean-fruit">
                                    </i>
                                </div>
                                <div>Surat Keterangan Tidak Mampu
                                    <div class="page-title-subheading">RT 12 - Kelurahan Tamansari
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="row">
                        <div class="col-md-12">
                          <a href="index.php" class="btn btn-success">Tambah</a><p></p>
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                  <div class="table-responsive">
                                      <table class="table table-striped table-hover table-bordered table-custom">
                                        <?php include 'koneksi.php';
                                        $query = mysqli_query($connection, "SELECT * FROM srt_ket_tdk_mampu");
                                        ?>
                                          <thead>
                                              <tr>
                                                  <td>No</td>
                                                  <td>Nama</td>
                                                  <td>TTL</td>
                                                  <td>Jenis Kelamin</td>
                                                  <td>Pekerjaan</td>
                                                  <td>Alamat</td>
                                                  <td>Tujuan Surat</td>
                                                  <td>File</td>
                                                  <td>Opsi</td>
                                              </tr>
                                          </thead>
                                          <tbody>
                                            <?php
                                            $no = 1;
                                            while ($data = mysqli_fetch_array($query)) {
                                              echo "
                                              <tr>
                                                <td>$no</td>
                                                <td>$data[nama]</td>
                                                <td>$data[ttl]</td>
                                                <td>$data[jk]</td>
                                                <td>$data[pekerjaan]</td>
                                                <td>$data[alamat]</td>
                                                <td>$data[tujuan]</td>
                                                <td>
                                                    <a href='file_srt_ket_tdk_mampu.php?id=$data[id]'
                                                    <button class='btn btn-link btn-sm'>$data[file]</button></a>
                                                </td>
                                                <td style='text-align:center'>
                                                    <a href='detail_srt_ket_tdk_mampu.php?id=$data[id]'
                                                    <button class='btn btn-light btn-sm'>Detail</button></a>
                                                </td>
                                              </tr>";
                                              $no++;
                                            }
                                             ?>
                                          </tbody>
                                      </table>
                                  </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
