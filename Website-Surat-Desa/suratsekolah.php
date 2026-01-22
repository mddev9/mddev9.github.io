<!doctype html>
<html lang="en" manifest="js/cache.manifest">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Klabang</title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="This is an example dashboard created using build-in elements and components.">
    <meta name="msapplication-tap-highlight" content="no">
    <link href="main.css" rel="stylesheet">
    <link href="assets/css/bootstrap-responsive.css" rel="stylesheet">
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
                        <span class="kabjem">PEMERINTAH KABUPATEN BONDOWOSO</span><br>
                        <span class="kecam">KECAMATAN Klabang DESA KLABANG</span><br>
                        <span class="alamat">Alamat : Jl. Raya Situbondo Telepon (0332) 562487</span>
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
            <span style="font-size: 16px;white-space:pre-wrap;">Nomor : 474 /     /35.09.12.2003/<span id="tahun"></span></span>
        </div>
        <br>
        <br>

        <div style="width: 650px;margin: 0;">
            <p class="font" style="text-indent: 40px; line-height: 1.5; font-size: 16px; margin-top: -25px;">Yang bertanda tangan dibawah
                ini kami, Kepala Desa Klabang, Kecamatan Klabang, Kabupaten Bondowoso, menerangkan bahwa : </p>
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
                <td class="padding" id="alamat">:</td>
            </tr>
        </table>
        <p class="font" style="font-size: 16px; margin-top: 5px; margin-bottom: -3px; ">Adalah orang tua/wali dari :</p>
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
                <td class="padding">Sekolah</td>
                <td class="padding" id="sekolah">: </span></td>
            </tr>
            <tr>
                <td class="padding">Kelas</td>
                <td class="padding" id="kelas">:</td>
            </tr>

        </table>
        <div style="width: 650px;margin: 0;">
            <p class="font" style="text-indent: 40px; line-height: 1.5; font-size: 16px;text-align: justify;">Bahwa
                benar yang tersebut diatas adalah warga kami penduduk Desa Klabang
                sebagaimana alamat tersebut diatas Selanjutnya mengingat kondisi ekonomi yang bersangkutan tidak mampu
                untuk mendapatkan Beasiswa.
            </p>
            <p class="font"
                style="text-indent: 40px; line-height: 1.5; font-size: 16px; margin-top:-10px; text-align: justify;">
                Surat keterangan ini diperlukan untuk : <span id="tujuan"></span>
            </p>
            <p class="font"
                style="text-indent: 40px; line-height: 1.5; font-size: 16px;margin-top:-10px; text-align: justify;">
                Demikian surat keterangan ini kami buat dengan sebenarnya untuk dapatnya dipergunakan seperlunya dan
                selanjutnya untuk menjadikan periksa.
            </p>
        </div>
        <br>
        <div style="width: 650px;">
            <div style="width: 200px; text-align: center; float: right;">
                <p class="font" style="font-size: 16px;" id="tgl"></p>
                <p class="font" style="font-size: 16px; margin-top: -15px;">Kepala Desa Klabang</p>
                <br>
                <br>
                <p class="font" style="font-size: 16px; font-weight: bold; text-decoration: underline;" id="kades"></p>
            </div>
        </div>
    </div>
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
                                <div>Surat Keterangan Sekolah
                                    <div class="page-title-subheading">Desa Klabang
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                    <h5 class="card-title">Orang tua</h5>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nama Orang tua</label>
                                        <input name="nama" placeholder="Masukkan Nama" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                                        <input name="ttl" placeholder="Masukkan Tempat Tanggal Lahir" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Jenis Kelamin</label>
                                        <select class="form-control" id="exampleFormControlSelect1" name="jk">
                                            <option>Pilih Jenis Kelamin</option>
                                            <option value="Laki - laki">Laki - laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Pekerjaan</label>
                                        <input name="pekerjaan" placeholder="Masukkan Pekerjaan" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Alamat</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                            name="alamat" type="text"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Tujuan Dibuatnya Surat</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                            name="tujuan" type="text"></textarea>
                                    </div>
                                    <h5 class="card-title">Siswa</h5>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nama Siswa</label>
                                        <input name="namamhs" placeholder="Masukkan Nama" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                                        <input name="ttlmhs" placeholder="Masukkan Tempat Tanggal Lahir" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Sekolah</label>
                                        <input name="sekolah" placeholder="Masukkan Sekolah" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Kelas</label>
                                        <input name="kelas" placeholder="Masukkan Kelas" type="text"
                                            class="form-control">
                                    </div>
                                    <button class="mt-1 btn btn-primary" onclick="tambah()">Preview</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script type="text/javascript" src="assets/scripts/main.js"></script>
    <script src="assets/js/jquery-1.8.3.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/script-surat/date.js"></script>
    <script src="assets/script-surat/suratsekolah.js"></script>
    <script src="variabel.js"></script>

</body>

</html>
