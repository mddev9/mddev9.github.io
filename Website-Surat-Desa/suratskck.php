<!doctype html>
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
    <style type="text/css">
        @page {
            size: auto;
            /* auto is the initial value */
            margin-top: 2cm;
            margin-left: 2.54cm;
            margin-bottom: 2.54cm;
            margin-right: 1.3cm;
            /* this affects the margin in the printer settings */
        }

        @media print {
            body * {
                visibility: hidden;
            }

            html,
            body {
                height: 100%;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden;
            }

            #tabel * {
                visibility: visible;
            }

        }

        .container {
            margin-top: 1.59cm;
            margin-left: 2.54cm;
            margin-bottom: 2.54cm;
            margin-right: 2.54cm;
        }

        .kop-surat {
            margin: auto;
            text-align: center;
        }

        .jenissurat {
            width: 600px;
            text-align: center;
        }

        .logo {
            width: 60px;
        }

        .font {
            font-family: 'Times New Roman';
        }

        .kabjem {
            font-size: 18px;
            font-weight: bold;
        }

        /* .kecam {
      font-size: 22px;
      font-weight: bold;
    } */

        .alamat {
            font-size: 16px;
            font-weight: bold;
        }

        .garis {
            width: 600px;
            margin-bottom: -8px;
        }

        .judulsurat {
            width: auto;
            margin: auto;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
        }

        .padding {
            padding-bottom: 8px;
        }

        .col-2 {
            width: 180px;
        }

        .col-1 {
            width: 15px;
        }

        .transform-y {
            margin: 0em;
            transform: scaleY(1.5);
            font-size: 22px;
            font-weight: bold;
        }

        .mt-minus-1 {
            margin-top: -20px;
        }

        .mt-minus {
            margin-top: -5px;
        }

        .font td {
            margin-bottom: -5px;
            padding: 0;
            border: none;
        }

        li {
            margin: -1px;
            padding: -1px;
        }

        tr,
        th {
            padding: 0;
        }

        /* table style */
        .tg {
            border-collapse: collapse;
            border-spacing: 0;
        }

        .tg td {
            border-color: black;
            border-style: solid;
            border-width: 1px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            overflow: hidden;
            padding: 9px 2px;
            word-break: normal;
        }

        .tg th {
            border-color: black;
            border-style: solid;
            border-width: 1px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: normal;
            overflow: hidden;
            padding: 0px 2px;
            word-break: normal;
        }

        .tg .tg-c3ow {
            border-color: inherit;
            text-align: center;
            vertical-align: top
        }

        .tg .tg-0pky {
            border-color: inherit;
            text-align: left;
            vertical-align: top
        }
    </style>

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
                        <span style="margin: 0em;font-size: 18px;" class="kabjem">PEMERINTAH KABUPATEN BONDOWOSO</span>
                        <p style="margin: 0em;transform: scaleY(1.0);font-size: 18px; font-weight: bold" class="kecam">KECAMATAN BONDOWOSO</p
                          style="margin: 0em;">
                        <span style="font-weight: bold;font-size: 26px;" class="kabupaten">KELURAHAN TAMANSARI</span><br>
                        </span>
                        <span>
                          <span style="font-weight: normal;" class="alamat">Alamat : Jl. Pelita No.51 Telepon (0623) 32420165</span><br>
                          <span style="font-weight: bold;" class="kabupaten">B O N D O W O S O</span>
                        </span>
                    </td>
                </tr>
            </thead>
        </table>
        <hr class="garis mt-minus" align="left" style="border: 1px solid black;">
        <br>
        <br>

        <div class="jenissurat font " style="margin-top: -25px;">
            <span style="text-decoration: underline;" class="judulsurat">SURAT KETERANGAN</span>
            <hr width="300px" style="margin-top: -5px; margin-bottom: -1px;">
            <span style="font-size: 14px;white-space: pre-wrap;">Nomor :331/   /430.11.11.5/<span id="tahun"></span></span>
        </div>
        <br>
        <br>
        <br>
        <div style="width: 600px;margin: 0;">
            <p class="font"
                style="margin-top: -50px; text-indent: 40px; line-height: 1; font-size: 14px; text-align: justify;">Yang bertanda tangan
                 bawah ini :
            </p>
          </div>
          <table class="font" style="font-size: 14px;border: 1px; margin-top: -9px;">
            <tr>
              <th></th>
              <th></th>
            </tr>
            <tr>
              <td class="padding" width="220px">Nama</td>
              <td class="padding">: MOH.ERFAN ROSJIDI,SH</td>
            </tr>
            <tr>
              <td class="padding" width="130px">NIP</td>
              <td class="padding">: 19640513 198701 1 003</td>
            </tr>
            <tr>
              <td class="padding" width="130px">Jabatan</td>
              <td class="padding">: LURAH TAMANSARI</td>
            </tr><br>
        </div>
        <table class="font" style="font-size: 14px; margin-top: -10px">
          <p class="font" style="font-size: 13px; margin-top: 5px; margin-bottom: -3px; text-indent: 40px; "> Dengan ini menerangkan bahwa :</p>
          <table class="font" style="font-size: 13px;">
            <tr>
                <td class="" width="220px">Nama</td>
                <td class="" id="nama">:</td>
            </tr>
            <tr>
                <td class="">Jenis Kelamin</td>
                <td class="" id="jk">:</td>
            </tr>
            <tr>
                <td class="">Tempar Tanggal Lahir</td>
                <td class="" id="ttl">:</td>
            </tr>
            <tr>
                <td class="">Kewarganegaraan</td>
                <td class="" id="negara">:</td>
            </tr>
            <tr>
                <td class="">Status</td>
                <td class="" id="stts">:</td>
            </tr>
            <tr>
                <td class="">Agama</td>
                <td class="" id="agama">:</td>
            </tr>

            <tr>
                <td class="">Pekerjaan</td>
                <td class="" id="pekerjaan">:</td>
            </tr>
            <tr>
                <td class="">Pendidikan</td>
                <td class="" id="pendidikan">:</td>
            </tr>
            <tr>
                <td class="" style="vertical-align: top;">Nomor Induk Kependudukan / KTP</td>
                <td class="" id="nik">:</td>
            </tr>
            <tr>
                <td class="" style="vertical-align: top;">Tempat Tinggal / Telp. HP</td>
                <td class="" style="line-height: 1;">: <span id="dusun"></span> , RT : <span id="rt"></span> RW : <span id="rw"></span> <br> Kelurahan Tamansari,
                    Kecamatan Bondowoso Kab. Bondowoso</td>
            </tr>
        </table>
        <br>
        <div style="width: 600px;margin-top: -10px;">
            <p class="font" style="text-indent: 40px; line-height: 1; font-size: 14px;text-align: justify;">Selama berada di Kelurahan Tamansari
              yang bersangkutan.
            </p>
        </div>
        <div style="width: 600px;margin-top: -15px;">
            <p class="font" style="text-indent: 40px; line-height: 1; font-size: 14px;text-align: justify;">1.Menunjukkan partisipasi yang baik
              terhadap Pemerintah Kelurahan Tamansari.
              <p class="font" style="text-indent: 40px; line-height: 1; font-size: 14px;text-align: justify; margin-top: -15px;">2.Tidak pernah melakukan perbuatan yang tidak terpuji,
                baik menurut Peraturan Pemerintah maupun Agama.
            </p>
        </div>
        <div style="width: 600px;margin-top: -15px;">
            <p class="font" style="text-indent: 40px; line-height: 1; font-size: 14px;text-align: justify;">Surat keterangan ini
              dipergunakan sebagai Surat Keterangan Catatan Kepolisian (SKCK)
              untuk kelengkapan persyaratan <span id="tujuan"></span>
            </p>
        </div>
        <br>

        <div style="width: 600px;">
            <div style="width: 190px; text-align: center; float: right;">
                <p class="font" style="font-size: 14px;" id="tgl"></p>
                <p class="font" style="font-size: 14px; margin-top: -10px;">LURAH TAMANSARI</p>
                <br>
                <br>
                <br>
                <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;" id="kades"></p>
                <p class="font" style="font-size: 12px; margin-top: -20px;">Penata Tk. I</p>
                <p class="font" style="font-size: 12px; margin-top: -20px;">NIP. 19640513 198701 1 003SABBIT </p>
            </div>
        </div>
        <div style="width: 600px;">
            <div style="width: 200px; text-align: center; ">
            </div>
        </div>
        <div style="width: 600px;">
            <div style="width: 150px; text-align: center; float: right;">
            </div>
        </div>
        <div style="width: 600px; margin-bottom: -17px;">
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
                                <div>Surat SKCK
                                    <div class="page-title-subheading">Desa Tamansari
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                    <h5 class="card-title">Surat Keterangan</h5>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nama</label>
                                        <input name="nama" placeholder="Masukkan Nama" type="text" class="form-control">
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
                                        <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                                        <input name="ttl" placeholder="Masukkan Tempat Tanggal Lahir" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Warga Negara</label>
                                        <input name="negara" placeholder="Masukkan Negara" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Status</label>
                                        <input name="stts" placeholder="Masukkan Status" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Agama</label>
                                        <input name="agama" placeholder="Masukkan Agama" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Pekerjaan</label>
                                        <input name="pekerjaan" placeholder="Masukkan Pekerjaan" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Dusun</label>
                                        <input name="dusun" placeholder="Masukkan Nama Dusun" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">RT</label>
                                        <input name="rt" placeholder="Masukkan RT" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">RW</label>
                                        <input name="rw" placeholder="Masukkan RW" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nomor Induk Kependudukan / KTP</label>
                                        <input name="nik" placeholder="Masukkan Nomor Induk Kependudukan / KTP" type="text"
                                            class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Tujuan Dibuatnya Surat</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                            name="tujuan" type="text"></textarea>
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
    <script src="assets/script-surat/suratskck.js"></script>
    <script src="variabel.js"></script>

</body>

</html>
