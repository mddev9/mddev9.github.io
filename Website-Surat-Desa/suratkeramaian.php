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
      margin-top: 1cm;
      margin-left: 2.54cm;
      margin-bottom: 2.54cm;
      margin-right: 1.3cm;
      /* this affects the margin in the printer settings */
    }

    @media print {
      body * {
        visibility: hidden;
      }


      #tabel * {
        visibility: visible;
      }

      html,
      body {
        height: 100%;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden;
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
            <img src="assets/img/bws.png" class="logo" padding="-10px" style="width: 150px;">
          </th>
          <td align="center" class="font" height="1px">
            <span style="margin: 0em;" class="kabjem">PEMERINTAH KABUPATEN BONDOWOSO</span><br>
            <p style="margin: 0em;transform: scaleY(1.0);font-weight: bold;" class="kecam">KECAMATAN BONDOWOSO</p
              style="margin: 0em;">
              <span style="font-weight: bold;font-size: 26px;" class="kabupaten">KELURAHAN TAMANSARI</span><br>
            </span><br>
            <span>
              <p style="margin-top: -25px;" class="alamat mt-minus-1">Alamat : Jl. Pelita No.51 Telepon (0623) 32420165</span><br>
              <span style="font-weight: bold; margin-top: -15px;" class="kabupaten">B O N D O W O S O</span>
            </span>
          </td>
        </tr>
      </thead>
    </table>
    <hr class="garis mt-minus" align="left" style="border-color: black;margin-top: -20px;">
    <br>
    <table>
      <tr>
        <th style="width: 100px;"></th>
        <th style="width: 10px;"></th>
        <th style="width: 325px;"></th>
        <th></th>
      </tr>
      <tr>
        <td>Nomor</td>
        <td>:</td>
        <td style="white-space: pre-wrap;">300/   /430.11.11.5/<span id="tahun"></span> </td>
        <td>Kepada Yth. Ka Satgas Percepatan Penanganan Covid-19 Kecamatan Bondowoso</td>
      </tr>
      <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>-1- </td>
      </tr>
      <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>Penting</td>
        <td>Di-</td>
      </tr>
      <tr>
        <td>Perihal</td>
        <td>:</td>
        <td>PERMOHONAN IJIN</td>
        <td style="text-align: center; font-weight: bold;
        text-decoration: underline;">B O N D O W O S O</td>
      </tr>
    </table>
    <br>
    <br>
    <br>
    <br>
    <div style="width: 550px;margin-left: 25px;">
      <p class="font"
        style="margin-top: -50px; text-indent: 40px; line-height: 1; font-size: 14px; text-align: justify;">Yang
        bertanda tangan dibawah ini :
      </p>
      <table class="font" style="font-size: 14px; margin-top: -10px">
        <tr>
          <th class="col-2"></th>
          <th></th>
        </tr>
        <tr>
          <td class="" width="125px">Nama</td>
          <td class="" id="nama">:</td>
        </tr>
        <tr>
          <td class="" width="125px">Jenis Kelamin</td>
          <td class="" id="jk">: <span></span></td>
        </tr>
        <tr>
          <td class="" width="125px">Tempat Tgl Lahir</td>
          <td class="" id="ttl">: </td>
        </tr>
        <tr>
          <td class="" width="125px">Warga Negara</td>
          <td class="" id="negara">:</td>
        </tr>
        <tr>
          <td class="" width="125px">Agama</td>
          <td class="" id="agama">:</td>
        </tr>
        <tr>
          <td class="" width="125px">Pekerjaan</td>
          <td class="" id="pekerjaan">:</td>
        </tr>
        <tr>
          <td class="" width="125px" style="vertical-align:top;">Alamat</td>
          <td class="" id="alamat">:</td>
        </tr>

      </table>

      <p class="font" style="text-indent: 40px; line-height: 1; font-size: 14px;text-align: justify;">Bahwa benar-benar
        yang tersebut diatas adalah warga kami penduduk Desa Tamansari
        Kecamatan Bondowoso, Kabupaten Bondowoso, Selanjutnya yang bersangkutan mengadakan acara” <span id="tujuan"></span> ” Yang akan
        dilaksanakan pada :
      </p>
      <table class="font" style="font-size: 14px; margin-top: -10px">
        <tr>
          <th class="col-2"></th>
          <th></th>
        </tr>
        <tr>
          <td class="" width="125px">Hari</td>
          <td class="" id="hari">:</td>
        </tr>
        <tr>
          <td class="" width="125px">Tanggal</td>
          <td class="" id="tanggal"><span></span>:</td>
        </tr>
        <tr>
          <td class="" width="125px">Jam</td>
          <td class="" id="jam">: </td>
        </tr>
        <tr>
          <td class="" width="125px"> Tempat</td>
          <td class=""id="tempat">:</td>
        </tr>
        <tr>
          <td class="" width="125px">Acara</td>
          <td class="" id="exampleFormControlTextarea1">:</td>
        </tr>
      </table>
      <p class="font" style="text-indent: 40px; line-height: 1; font-size: 14px;text-align: justify;">Untuk itu mohon
        pemberian ijin demi terlaksananya acara tersebut.

        Demikian permohonan ijin kami, atas kerjasamanya disampaikan terima kasih.

      </p>
      <div style="width: 600px;margin-top: 20px; ">
        <div style="width: 200px; text-align: center; float: right; margin-right: 60px;">
          <p class="font" style="font-size: 14px;" id="tgl"></p>
          <p class="font" style="font-size: 14px; margin-top: -10px;">LURAH TAMANSARI</p>
          <br>
          <br>
          <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;" id="kades"></p>
          <p class="font" style="font-size: 12px; margin-top: -15px; margin-top: -25px;">Penata Tk. I</p>
          <p class="font" style="font-size: 12px; margin-top: -15px; margin-top: -25px;">NIP. 19640513 198701 1 003SABBIT </p>
        </div>
      </div>
      <div style="width: 600px; margin-top:-5px;margin-bottom: -17px;">
        <div style="width: 200px; text-align: center; ">
        </div>
      </div>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <center>
        <p style="margin-left: 165px;" class="font">Mengetahui</p>
      </center>
      <div style="width: 600px;margin-top: 20px; ">
        <div style="width: 150px; text-align: center; float: right; margin-right: 60px;">
          <p class="font" style="font-size: 14px; margin-top: -10px;">KOMANDAN</p>
          <p class="font" style="font-size: 14px; margin-top: -25px;">RAYON MILITER 0822/01</p>
          <br>
          <br>
          <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline; margin-top: -25px;">.................</p>
        </div>
      </div>
      <div style="width: 600px; margin-top:-5px;margin-bottom: -17px;">
        <div style="width: 200px; text-align: center; ">
          <p class="font" style="font-size: 14px;"></p>
          <p class="font" style="font-size: 14px; margin-top: 0px;">KEPALA KEPOLISIAN</p>
          <p class="font" style="font-size: 14px; margin-top: -25px;">SEKTOR KOTA</p>
          <br>
          <br>
          <p class="font" style="font-size: 14px; font-weight: bold;  ">.................</p>
        </div>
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
                <div>Surat Keramaian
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
                  <h5 class="card-title">Surat Keterangan</h5>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Nama</label>
                    <input name="nama" placeholder="Masukkan Nama" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                    <input name="ttl" placeholder="Masukkan Tempat Tanggal Lahir" type="text" class="form-control">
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
                    <label for="examplePassword" class="">Warga Negara</label>
                    <input name="negara" placeholder="Masukkan Negara" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Agama</label>
                    <input name="agama" placeholder="Masukkan Agama" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Pekerjaan</label>
                    <input name="pekerjaan" placeholder="Masukkan Pekerjaan" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlTextarea1">Alamat</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="alamat"
                      type="text"></textarea>
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlTextarea1">Acara</label>
                    <textarea class="form-control" id="acara" rows="3" name="tujuan"
                      type="text"></textarea>
                  </div>
                  <h5 class="card-title">Jadwal</h5>
                  <div class="position-relative form-group">
                      <label for="examplePassword" class="">Hari</label>
                      <input name="hari" placeholder="Masukkan Hari" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                      <label for="examplePassword" class="">Tanggal</label>
                      <input name="tanggal" placeholder="Masukkan Tanggal" type="text"
                          class="form-control">
                  </div>
                  <div class="position-relative form-group">
                      <label for="examplePassword" class="">Jam</label>
                      <input name="jam" placeholder="Masukkan Jam" type="text"
                          class="form-control">
                  </div>
                  <div class="position-relative form-group">
                      <label for="examplePassword" class="">Tempat</label>
                      <input name="tempat" placeholder="Masukkan Pekerjaan" type="text"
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
  <script src="assets/script-surat/suratkeramaian.js"></script>
  <script src="variabel.js"></script>
</body>

</html>
