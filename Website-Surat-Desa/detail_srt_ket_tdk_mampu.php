<!doctype html>
<?php include 'koneksi.php'; ?>
<?php
  $query = mysqli_query($connection, "SELECT * FROM srt_ket_tdk_mampu WHERE id = '$_GET[id]'");
  $data = mysqli_fetch_assoc($query);
?>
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
    <link rel=”stylesheet” href="assets/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div id="tabel">
        <table>
            <thead>
                <tr>
                    <th rowspan="3" width="100px" align="left">
                        <img src="assets/img/bws.png" class="logo" padding="-10px" style="width: 120px;">
                    </th>
                    <td align="center" class="font" height="1px">
                        <span class="kabjem">PEMERINTAH KABUPATEN BONDOWSO</span><br>
                        <span class="kecam">KECAMATAN BONDOWSO DESA TAMANSARI</span><br>
                        <span class="alamat">Alamat : Jl. Pelita No.51 Telepon (0623) 3242016</span>
                    </td>
                </tr>
            </thead>
        </table>
        <hr class="garis" align="left">
        <hr align="left" style="border-color: black;">
        <br>
        <div class="jenissurat font" style="margin-top: -10px;">
            <span class="judulsurat">SURAT KETERANGAN TIDAK MAMPU</span>
            <hr width="300px" style="margin-top: -1px; margin-bottom: -1px; border: 1px solid black;">
            <span style="font-size: 13px;white-space:pre-wrap;">Nomor : 422.5  /     /430.11.11.5 /<span id="tahun"></span> </span>
        </div>
        <br>
        <br>

        <div style="width: 650px;margin: 0;">
            <p class="font" style="text-indent: 40px; line-height: 1.5; font-size: 16px; margin-top: -25px;">Yang bertanda tangan di bawah ini,
              Lurah Tamansari Kecamatan Bondowoso Kabupaten Bondowoso dengan ini menerangkan bahwa : </p>
        </div>
        <table class="font" style="font-size: 16px;">
            <tr>
                <td class="padding" width="150px">Nama</td>
                <td class="padding" id="peminta">:</td>
            </tr>
            <tr>
                <td class="padding" width="150px">Tempat Tanggal Lahir</td>
                <td class="padding" id="ttl">:</td>
            </tr>
            <tr>
                <td class="padding" class="padding">Jenis Kelamin</td>
                <td class="padding" id="jk">:</td>
            </tr>
            <tr>
                <td class="padding">Pekerjaan</td>
                <td class="padding" id="pekerjaan">:</td>
            </tr>
            <tr>
                <td class="padding" style="vertical-align:top;">Alamat</td>
                <td class="padding" id="alamat" >:</td>
            </tr>
        </table>
        <p class="font" style="font-size: 16px; margin-top: 5px; margin-bottom: -3px; ">orang tersebut diatas adalah orang tua / wali  dari :</p>
        <table class="font" style="font-size: 16px;">
            <tr>
                <td class="padding" width="150px">Nama</td>
                <td class="padding" id="namamhs">:</td>
            </tr>
            <tr>
                <td class="padding">Tempat Tanggal Lahir</td>
                <td class="padding" id="ttlmhs">:</td>
            </tr>
            <tr>
                <td class="padding">Univ / Fakultas</td>
                <td class="padding" >: <span id="univ"></span>/<span id="fak"> </span></td>
            </tr>
            <tr>
                <td class="padding">Prodi / Jurusan</td>
                <td class="padding" id="jurusan">:</td>
            </tr>
            <tr>
                <td class="padding">Semester</td>
                <td class="padding" id="semester">:</td>
            </tr>
        </table>
        <br>
        <div style="width: 650px;margin: 0;">
            <p class="font" style="text-indent: 40px; line-height: 1.5; font-size: 16px;text-align: justify;">Yang bersangkutan merupakan
              keluarga kurang sejahtera.
            </p>
            <p class="font"
                style="text-indent: 40px; line-height: 1.5; font-size: 16px; margin-top:-10px; text-align: justify;">
                Demikian Surat keterangan ini dibuat sebagai <span id="tujuan"></span>
            </p>
        </div>
        <br>
        <div style="width: 600px;">
            <div style="width: 200px; text-align: center; float: right;">
                <p class="font" style="font-size: 16px;" id="tgl"></p>
                <p class="font" style="font-size: 16px; margin-top: -15px;">LURAH TAMANSARI</p>
                <br>
                <br>
                <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;" id="kades"></p>
                <p class="font" style="font-size: 12px; margin-top: -15px;">Penata Tk. I</p>
                <p class="font" style="font-size: 12px; margin-top: -15px;">NIP. 19640513 198701 1 003SABBIT </p>
            </div>
        </div>
    </div>

    <!-- FORM -->
    <div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header">
      <?php include "navigation.php" ?>
        <!-- <script type="text/javascript" src="assets/js/navigation.js"></script> -->
        <div class="app-main">
          <?php include "sidebar.php" ?>
            <!-- <script type="text/javascript" src="assets/js/sidebar.js"></script> -->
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
                                    <div class="page-title-subheading">Desa Tamansari
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="row">
                        <div class="col-md-12">
                          <a href="list_srt_ket_tdk_mampu.php" class="btn btn-info">List Surat</a>
                          <button class="btn btn-primary" onclick="tambah()">Preview</button><p></p>
                          <form class="" action="proses_srt_ket_tdk_mampu.php" method="post">
                          <fieldset disabled>
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                    <h5 class="card-title">Orang tua</h5>
                                    <input type="hidden" name="id" value="<?php echo $data['id'] ?>">
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nama Orang tua</label>
                                        <input name="nama" placeholder="Masukkan Nama" type="text" class="form-control"
                                        value="<?php echo $data['nama'] ?>">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                                        <input name="ttl" placeholder="Masukkan Tempat Tanggal Lahir" type="text"
                                            class="form-control" value="<?php echo $data['ttl'] ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Jenis Kelamin</label>
                                        <select class="form-control" id="exampleFormControlSelect1" name="jk" required>
                                            <option>Pilih Jenis Kelamin</option>
                                            <option value="Laki - laki">Laki - laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Pekerjaan</label>
                                        <input name="pekerjaan" placeholder="Masukkan Pekerjaan" type="text"
                                            class="form-control" value="<?php echo $data['pekerjaan'] ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Alamat</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                            name="alamat" type="text" required><?php echo $data['alamat'] ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Tujuan Dibuatnya Surat</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                            name="tujuan" type="text" required><?php echo $data['tujuan'] ?></textarea>
                                    </div>
                                    <h5 class="card-title">Mahasiswa</h5>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nama Mahasiswa</label>
                                        <input name="namamhs" placeholder="Masukkan Nama" type="text" class="form-control"
                                        value="<?php echo $data['namamhs'] ?>">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                                        <input name="ttlmhs" placeholder="Masukkan Tempat Tanggal Lahir" type="text"
                                            class="form-control" value="<?php echo $data['ttlmhs'] ?>">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Universitas</label>
                                        <input name="univ" placeholder="Masukkan Pekerjaan" type="text"
                                            class="form-control" value="<?php echo $data['univ'] ?>">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Fakultas</label>
                                        <input name="fak" placeholder="Masukkan Pekerjaan" type="text"
                                            class="form-control" value="<?php echo $data['fak'] ?>">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Jurusan</label>
                                        <input name="jurusan" placeholder="Masukkan Pekerjaan" type="text"
                                            class="form-control" value="<?php echo $data['jurusan'] ?>">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Semester</label>
                                        <input name="semester" placeholder="Masukkan Pekerjaan" type="text"
                                            class="form-control" value="<?php echo $data['semester'] ?>">
                                    </div></fieldset>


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
