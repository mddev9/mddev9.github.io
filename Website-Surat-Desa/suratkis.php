<!doctype html>
<html lang="en" manifest="js/cache.manifest">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta http-equiv="Content-Language" content="en">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Griya Klabang Permai</title>
  <meta name="viewport"
    content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
  <meta name="description" content="This is an example dashboard created using build-in elements and components.">
  <meta name="msapplication-tap-highlight" content="no">
  <link href="main.css" rel="stylesheet">
  <link href="assets/css/bootstrap-responsive.css" rel="stylesheet">

  <style>
    @page {
      size: auto;
      /* auto is the initial value */
      margin-top: 1cm;
      margin-left: 2.54cm;
      margin-bottom: 1.3;
      margin-right: 1.54 cm;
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

    #tabel .container {
      margin-top: 1.59cm;
      margin-left: 2.54cm;
      margin-bottom: 2.54cm;
      margin-right: 2.54cm;
    }

    #tabel .kop-surat {
      margin: auto;
      text-align: center;
    }

    #tabel .jenissurat {
      width: 600px;
      text-align: center;
    }

    #tabel .logo {
      width: 60px;
      margin-bottom: -10px;
    }

    #tabel .font {
      font-family: 'Times New Roman';
    }

    #tabel .kabjem {
      font-size: 18px;
      font-weight: bold;
      margin-top: -50px;
      ;
    }

    #tabel .kecam {
      font-size: 22px;
      font-weight: bold;
    }

    #tabel .alamat {
      font-size: 16px;
      font-weight: bold;
    }

    #tabel .garis {
      width: 600px;
      margin-top: -2px;
      border: 1px solid black;
      margin-bottom: -8px;
    }

    #tabel .judulsurat {
      width: auto;
      margin: auto;
      text-align: center;
      font-weight: bold;
      font-size: 16px;
    }

    #tabel .padding {
      padding-bottom: 8px;
    }

    /* table, th, td {
        border: 1px solid black;
      } */
    table {
      border-spacing: 0px;
    }

    #tabel html,
    #tabel body,
    #tabel div,
    #tabel span,
    #tabel applet,
    #tabel object,
    #tabel iframe,
    #tabel h1,
    #tabel h2,
    #tabel h3,
    #tabel h4,
    #tabel h5,
    #tabel h6,
    #tabel p,
    #tabel blockquote,
    #tabel pre,
    #tabel a,
    #tabel abbr,
    #tabel acronym,
    #tabel address,
    #tabel big,
    #tabel cite,
    #tabel code,
    #tabel del,
    #tabel dfn,
    #tabel em,
    #tabel ins,
    #tabel kbd,
    #tabel q,
    #tabel s,
    #tabel samp,
    #tabel small,
    #tabel strike,
    #tabel strong,
    #tabel sub,
    #tabel sup,
    #tabel tt,
    #tabel var,
    #tabel b,
    #tabel u,
    #tabel i,
    #tabel center,
    #tabel dl,
    #tabel dt,
    #tabel dd,
    #tabel ol,
    #tabel ul,
    #tabel li,
    #tabel fieldset,
    #tabel form,
    #tabel label,
    #tabel legend,
    #tabel table,
    #tabel caption,
    #tabel tbody,
    #tabel tfoot,
    #tabel thead,
    #tabel tr,
    #tabel td,
    #tabel article,
    #tabel aside,
    #tabel canvas,
    #tabel details,
    #tabel embed,
    #tabel figure,
    #tabel figcaption,
    #tabel footer,
    #tabel header,
    #tabel hgroup,
    #tabel menu,
    #tabel nav,
    #tabel output,
    #tabel ruby,
    #tabel section,
    #tabel summary,
    #tabel time,
    #tabel mark,
    #tabel audio,
    video {
      margin: 0;
      padding: 0;
      border: 0;
      font-size: 100%;
      font: inherit;
      vertical-align: baseline;
    }

    /* HTML5 display-role reset for older browsers */
    #tabel article,
    aside,
    details,
    figcaption,
    figure,
    footer,
    header,
    hgroup,
    menu,
    nav,
    section {
      display: block;
    }

    #tabel body {
      line-height: 0;
    }

    #tabel ol,
    ul {
      list-style: none;
    }

    #tabel blockquote,
    q {
      quotes: none;
    }

    blockquote:before,
    blockquote:after,
    q:before,
    q:after {
      content: '';
      content: none;
    }

    #tabel table {
      border-collapse: collapse;
      border-spacing: 0;
    }

    #header font {
      padding-top: 0px;
      margin-top: 0;
    }
  </style>

</head>

<body>
  <div id="tabel">
    <table id="header">
      <thead>
        <tr>
          <td rowspan="3" width="100px" align="left" cellspacing="0" cellpadding="0">
            <img src="assets/img/bws.png" class="logo">
          </td>
          <td align="center" class="font" style="vertical-align: top;">
            <span class="kabjem">PEMERINTAH KABUPATEN BONDOWSO</span><br>
            <p style="margin: 0em;transform: scaleY(1.5);" class="kecam">KECAMATAN KLABANG DESA KLABANG</p
              style="margin: 0em;"><br>
            <p style="margin-top: -18.5px;" class="alamat">Alamat : Jl. Raya Situbondo Telepon (0332) 562487</p
              style="margin-top: -18px;">
          </td>
        </tr>
      </thead>
    </table>
    <hr class="garis" align="left">
    <!-- <hr align="left" style="border-color: black;"> -->
    <br>
    <br>

    <div style="margin-top: -15px;" class="jenissurat font">
      <span class="judulsurat">SURAT KETERANGAN</span>
      <hr width="300px" style="margin-top: -1px; margin-bottom: -1px;">
      <span style="font-size: 14px;white-space: pre-wrap;">Nomor : 517 /    /35.09.12.2003/<span id="tahun"></span></span>
    </div>
    <br>
    <br>
    <br>
    <div style="width: 600px;margin: 0;">
      <p class="font"
        style="text-indent: 40px; line-height: 1.5; font-size: 14px; text-align: justify; margin-top: -45px;">Yang
        bertanda tangan dibawah ini kami kepala Desa Sumberejo, Kecamatan Ambulu, kabupaten jember, menerngakan dengan
        sebenarnya bahwa :</p>
    </div>
    <table class="font" style="font-size: 14px;border: 1px;">
      <tr>
        <th style="width: 20px; "></th>
        <th></th>
        <th></th>
      </tr>
      <tr height="-10px" style="font-weight: bold;">
        <td>1</td>
        <td class="" width="125px">Data di KK</td>
        <td class="" id="KK">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Nama Lengkap</td>
        <td class="" id="namakk">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Jenis Kelamin</td>
        <td class="" id="jkkk">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Tempat tanggal lahir</td>
        <td class="" id="ttlkk">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Warga Negara</td>
        <td class="" id="negarakk">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Agama</td>
        <td class="" id="agamakk">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px" style="vertical-align:top;">Alamat</td>
        <td class="" id="alamatkk">:</td>
      </tr>
    </table>
    <table class="font" style="font-size: 14px;border: 1px; ">
      <tr>
        <th style="width: 20px;"></th>
        <th></th>
        <th></th>
      </tr>
      <tr style="font-weight: bold;">
        <td>2</td>
        <td class="" width="125px">Data di KTP</td>
        <td class="">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Nama Lengkap</td>
        <td class="" id="namaktp">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Jenis Kelamin</td>
        <td class="" id="jkktp">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Tempat tanggal lahir</td>
        <td class="" id="ttlktp">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Warga Negara</td>
        <td class="" id="negaraktp">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Agama</td>
        <td class="" id="agamaktp">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px" style="vertical-align:top;">Alamat</td>
        <td class="" id="alamatktp">:</td>
      </tr>
    </table>
    <table class="font" style="font-size: 14px;border: 1px; ">
      <tr>
        <th style="width: 20px;"></th>
        <th></th>
        <th></th>
      </tr>
      <tr style="font-weight: bold;">
        <td>3</td>
        <td class="" width="125px">Data Di Kartu KIS</td>
        <td class="">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Nama Lengkap</td>
        <td class="" id="namakis">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Jenis Kelamin</td>
        <td class="" id="jkkis">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Tempat tanggal lahir</td>
        <td class="" id="ttlkis">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Warga Negara</td>
        <td class="" id="negarakis">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px">Agama</td>
        <td class="" id="agamakis">:</td>
      </tr>
      <tr>
        <td></td>
        <td class="" width="125px" style="vertical-align:top;">Alamat</td>
        <td class="" id="alamatkis">:</td>
      </tr>
    </table>



    <div style="width: 600px;margin: 0;">
      <p class="font" style="text-indent: 40px; line-height: 1.5; font-size: 14px;text-align: justify;">Data tersebut
        diatas benar – benar penduduk Desa Sumberejo, Kecamatan Ambulu, Kabupaten Jember, menerangkan dengan sebenarnya
        bahwa data tersebut adalah satu orang yang sama dan data yang benar adalah yang tercantum dalam <span
          id="benar"></span>
      </p>
      <p class="font" style="text-indent: 40px; line-height: 1.5; font-size: 14px;  text-align: justify;">Surat
        keterangan ini diberikan untuk : <span id="tujuan"></span>
      </p>
      <p class="font" style="text-indent: 40px; line-height: 1.5; font-size: 14px; text-align: justify;">Demikian
        surat keterangan ini kami buat dengan sebenarnya dan dipergunakan sebagaimana mestinya
      </p>
    </div>
    <br>

    <div style="width: 600px;">
      <div style="width: 150px; text-align: center; float: right;">
        <p class="font" style="font-size: 14px;" id="tgl"></p>
        <p class="font" style="font-size: 14px;">Kepala Desa Sumberejo</p>
        <br>
        <br>
        <br>
        <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;" id="kades"></p>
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
                <div>Surat KIS
                  <div class="page-title-subheading">RT 14 - Griya Klabang Permai
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="main-card mb-3 card">
                <div class="card-body">
                  <h5 class="card-title">Data Di KK</h5>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Nama</label>
                    <input name="namakk" placeholder="Masukkan Nama" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlSelect1">Jenis Kelamin</label>
                    <select class="form-control" id="exampleFormControlSelect1" name="jkkk">
                      <option>Pilih Jenis Kelamin</option>
                      <option value="Laki - laki">Laki - laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                    <input name="ttlkk" placeholder="Masukkan Tempat Tanggal Lahir" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Warga Negara</label>
                    <input name="negarakk" placeholder="Masukkan Negara" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Agama</label>
                    <input name="agamakk" placeholder="Masukkan Agama" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlTextarea1">Alamat</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="alamatkk"
                      type="text"></textarea>
                  </div>
                  <h5 class="card-title">Data Di KTP</h5>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Nama</label>
                    <input name="namaktp" placeholder="Masukkan Nama" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlSelect1">Jenis Kelamin</label>
                    <select class="form-control" id="exampleFormControlSelect1" name="jkktp">
                      <option>Pilih Jenis Kelamin</option>
                      <option value="Laki - laki">Laki - laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                    <input name="ttlktp" placeholder="Masukkan Tempat Tanggal Lahir" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Warga Negara</label>
                    <input name="negaraktp" placeholder="Masukkan Negara" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Agama</label>
                    <input name="agamaktp" placeholder="Masukkan Agama" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlTextarea1">Alamat</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="alamatktp"
                      type="text"></textarea>
                  </div>
                  <h5 class="card-title">Data Di Kartu KIS</h5>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Nama</label>
                    <input name="namakis" placeholder="Masukkan Nama" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlSelect1">Jenis Kelamin</label>
                    <select class="form-control" id="exampleFormControlSelect1" name="jkkis">
                      <option>Pilih Jenis Kelamin</option>
                      <option value="Laki - laki">Laki - laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Tempat Tanggal Lahir</label>
                    <input name="ttlkis" placeholder="Masukkan Tempat Tanggal Lahir" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Warga Negara</label>
                    <input name="negarakis" placeholder="Masukkan Negara" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Agama</label>
                    <input name="agamakis" placeholder="Masukkan Agama" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlTextarea1">Alamat</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="alamatkis"
                      type="text"></textarea>
                  </div>
                  <hr>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Data Yang Benar pada Kartu </label>
                    <input name="benar" placeholder="Masukkan Nama Kartu" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlTextarea1">Tujuan Dibuatnya Surat</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="tujuan"
                      type="text"></textarea>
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
  <script src="assets/script-surat/kis.js"></script>
  <script src="variabel.js"></script>
</body>

</html>
