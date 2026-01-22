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
      margin-top: 0.5cm;
      margin-left: 2.54cm;
      margin-bottom: 0.5cm;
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
        transform: scale(.95);
        vertical-align: top;
        margin: auto;
      }

      #tabel * {
        visibility: visible;
      }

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
    #tabel p{
       margin: 0;
      border: 0;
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
    #tabel .container {
      margin-top: 0cm;
      margin-left: 2.54cm;
      margin-bottom: 0cm;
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
    }

    #tabel .font {
      font-family: 'Times New Roman';
    }

    #tabel .kabjem {
      font-size: 18px;
      font-weight: bold;
    }

    /* .kecam {
        font-size: 22px;
        font-weight: bold;
      } */

    #tabel .alamat {
      font-size: 16px;
      font-weight: bold;
    }

    #tabel .garis {
      width: 600px;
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

    #tabel .col-2 {
      width: 180px;
    }

    #tabel .col-1 {
      width: 15px;
    }

    #tabel .transform-y {
      margin: 0em;
      transform: scaleY(1.5);
      font-size: 22px;
      font-weight: bold;
    }

    #tabel .mt-minus-1 {
      margin-top: -20px;
    }

    #tabel .mt-minus {
      margin-top: -5px;
    }

    .font td {
      margin-bottom: 0px;
      padding: 0;
      border: none;
    }

    li {
      margin: -1px;
      padding: -1px;
    }

    tr,
    th{
      padding: 0;
    }

    /* table style */
    #tabel .tg {
      border-collapse: collapse;
      border-spacing: 0;
    }

    #tabel .tg td {
      border-color: black;
      border-style: solid;
      border-width: 1px;
      font-family: Arial, sans-serif;
      font-size: 14px;
      overflow: hidden;
      padding: 9px 2px;
      word-break: normal;
    }

    #tabel .tg th {
      border-color: black;
      border-style: solid;
      border-width: 1px;
      font-family: Arial, sans-serif;
      font-size: 14px;
      font-weight: normal;
      overflow: hidden;
      padding: 0px 0px;
      word-break: normal;
    }

    #tabel .tg .tg-c3ow {
      border-color: inherit;
      text-align: center;
      vertical-align: top
    }

    #tabel .tg .tg-0pky {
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
          <th rowspan="3" width="150px" align="left">
            <img src="assets/img/bws.png" class="logo" padding="-10px" style="width: 120px;">
          </th>
          <td align="center" class="font" height="1px">
            <span style="margin: 0em;" class="kabjem">PEMERINTAH KABUPATEN BONDOWOSO</span><br>
              <p style="margin: 0em;transform: scaleY(1.0);font-weight: bold;" class="kecam">KECAMATAN BONDOWOSO</p
                style="margin: 0em;">
              <span style="font-weight: bold;font-size: 26px;" class="kabupaten">KELURAHAN TAMANSARI</span><br>
            </span><br>
            <span>
              <p class="alamat mt-minus-1">Alamat : Jl. Pelita No.51 Telepon (0623) 32420165</span><br>
              <span style="font-weight: bold;" class="kabupaten">B O N D O W O S O</span>
            </span>
          </td>
        </tr>
      </thead>
    </table>
    <hr class="garis" align="left">
    <hr align="left" style="border-color: black;margin-top: -20px;">
    <br>
    <div class="jenissurat font " style="margin-top: -30px;">
      <span class="judulsurat">SURAT KETERANGAN PINDAH TEMPAT</span>
      <hr width="300px" style="margin-top: -5px; margin-bottom: -1px;">
      <span style="font-size: 14px;white-space: pre-wrap;">Nomor :460/    /430.11.11.5/<span id="tahun"></span></span>
    </div>
    <br>
    <br>
    <br>
    <div style="width: 600px;margin-top: -2px;">
      <p class="font"
        style="margin-top: -55px; text-indent: 40px; line-height: 1; font-size: 14px; text-align: justify;">Yang
        bertanda tangan dibawah ini Lurah Tamansari Kecamatan Bondowoso Kabupaten Bondowoso, menerangkan ; </p>
    </div>
    <table class="font" style="font-size: 14px; margin-top: 0px">
      <tr>
        <td class="">1</td>
        <td class="" width="125px">Nama Lengkap</td>
        <td class="" id="nama">:</td>
      </tr>
      <tr>
        <td class="">2</td>
        <td class="" width="125px">Jenis Kelamin</td>
        <td class="" id="jk">:</td>
      </tr>
      <tr>
        <td class="">3</td>
        <td class="" width="125px">Dilahirkan</td>
        <td class="">: Di <span id="tempat"></span>, <span id="tl"></span>(Umur <span id="umur"></span> Tahun)</td>
      </tr>
      <tr>
        <td class="">4</td>
        <td class="" width="125px">Kewarganegaraan</td>
        <td class="" id="negara">:</td>
      </tr>
      <tr>
        <td class="">5</td>
        <td class="" width="125px">Agama</td>
        <td class="" id="agama">:</td>
      </tr>
      <tr>
        <td class="">6</td>
        <td class="" width="125px">Status Perkawinan</td>
        <td class="" id="status">:</td>
      </tr>
      <tr>
        <td class="">7</td>
        <td class="" width="125px">Pekerjaan</td>
        <td class="" id="pekerjaan">:</td>
      </tr>
      <tr>
        <td >8</td>
        <td  width="125px">Pendidikan</td>
        <td id="pendidikan" >:</td>
      </tr>
      <tr>
        <td class="">9</td>
        <td class="" width="125px">Alamat asal</td>
        <td class="">: <span id="dusun"></span> , RT : <span id="rt"></span> RW : <span id="rw"></span> <br> Kelurahan Tamansari, Kecamatan Bondowoso
          Kab. Bondowoso</td>
      </tr>
      <tr>
        <td class="">10</td>
        <td class="" width="125px">Nomor NIK</td>
        <td class="" id="nik">:</td>
      </tr>
      <tr>
        <td class="">11</td>
        <td class="" width="125px">Nomor KK</td>
        <td class="" id="kk">:</td>
      </tr>
      <tr>
        <td class="">12</td>
        <td class="" width="125px">Pindah Ke</td>
        <td class="">: Dusun <span id="dusunp"></span> RT <span id="rtp"></span> / RW <span id="rwp"></span></td>
      </tr>
      <tr>
        <td class=""></td>
        <td class="" width="125px">
          <li>Desa/Kel</li>
        </td>
        <td class="" id="desap">:</td>
      </tr>
      <tr>
        <td class=""></td>
        <td class="" width="125px">
          <li>Kecamatan</li>
        </td>
        <td class="" id="kecp">:</td>
      </tr>
      <tr>
        <td class=""></td>
        <td class="" width="125px">
          <li>Kabupaten</li>
        </td>
        <td class="" id="kabp">:</td>
      </tr>
      <tr>
        <td class=""></td>
        <td class="" width="125px">
          <li>Provinsi</li>
        </td>
        <td class="" id="provp">:</td>
      </tr>
      <tr>
        <td class="">13</td>
        <td class="" width="125px">Pada Tanggal</td>
        <td class="" id="tglp">:</td>
      </tr>
      <tr>
        <td class="">14</td>
        <td class="" width="125px">Alasan Pindah</td>
        <td class="" id="alasanp">:</td>
      </tr>
      <tr>
        <td class="">15</td>
        <td class="" width="125px">Pengikut </td>
        <td class="">:</td>
      </tr>
    </table>
    <table class="tg" style="table-layout: fixed; width: 565px">
      <colgroup>
        <col style="width: 34px">
        <col style="width: 130px">
        <col style="width: 34px">
        <col style="width: 66px">
        <col style="width: 54px">
        <col style="width: 130px">
        <col style="width: 84px">
        <col style="width: 74px">
      </colgroup>
      <thead>
        <tr>
          <th class="tg-c3ow" rowspan="2"><br>No<br></th>
          <th class="tg-c3ow" rowspan="2"><br>Nama<br></th>
          <th class="tg-c3ow" colspan="2">Jenis Kelamin</th>
          <th class="tg-c3ow" rowspan="2"><br>Umur<br></th>
          <th class="tg-c3ow" rowspan="2"><br>Status Perkawinan</th>
          <th class="tg-c3ow" rowspan="2"><br>Pendidikan<br></th>
          <th class="tg-c3ow" rowspan="2"><br>Ket<br></th>
        </tr>
        <tr>
          <td class="tg-c3ow" style="padding: 0;"><span style="font-weight:bold">L</span></td>
          <td class="tg-c3ow" style="padding: 0;"><span style="font-weight:bold">P</span></td>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
        </tr>
        <tr>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
        </tr>
        <tr>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
        </tr>
        <tr>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
        </tr>
        <tr>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
        </tr>
        <tr>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
        </tr>
        <tr>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
          <td class="tg-0pky"></td>
        </tr>

      </tbody>
    </table>
    <span style="font-style: italic;" class="font">coret yang tidak perlu</span>

    <div style="width: 600px;margin: 0;">
      <p class="font" style="text-indent: 40px; line-height: 1; font-size: 14px;text-align: justify;">Demikian surat
        keterangan ini kami buat dengan sebenarnya untuk dipergunakan seperlunya dan selanjutnya untuk menjadikan
        periksa
      </p>
    </div>
    <br>

    <div style="width: 600px;margin-top: -10px;">
      <div style="width: 200px; text-align: center; float: right;">
        <p class="font" style="font-size: 14px;margin-bottom: 2px;" id="tgl"></p>
        <p class="font" style="font-size: 14px; margin-top: -10px;">LURAH TAMANSARI</p>
        <br>
        <br>
        <br>
        <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;" id="kades"></p><br>
        <p class="font" style="font-size: 12px; margin-top: -15px; margin-top: -25px;">Penata Tk. I</p><br>
        <p class="font" style="font-size: 12px; margin-top: -15px; margin-top: -25px;">NIP. 19640513 198701 1 003SABBIT </p>
      </div>
    </div>
    <div style="width: 600px; margin-top: -10px;margin-bottom: -5px;">
    </div>
    <span class="font" style="font-style: italic; font-weight: bold; ">Catatan :</span><br>
    <span class="font" style="font-size: small;line-height: 1;">Pada waktu surat keterangan pindah tempat
      diberikan</span>
    <p class="font" style="font-size: small;margin-top: -5px;">Nama ybs pada KK dicoret dan KTP dicabut</p>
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
                      <div>Surat Pindah
                          <div class="page-title-subheading">Desa Tamansari
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <!-- <form class="" action="proses_srt_pindah.php" method="post" enctype="multipart/form-data"> -->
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
                    <label for="examplePassword" class="">Dilahirkan</label>
                    <div class="form-row">
                      <div class="col">
                        <input type="text" name="tempat" class="form-control" placeholder="Tempat Lahir">
                      </div>
                      <div class="col">
                        <input type="text" name="tl" class="form-control" placeholder="Tanggal Lahir">
                      </div>
                      <div class="col">
                        <input type="text" name="umur" class="form-control" placeholder="Umur">
                      </div>
                    </div>
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Warga Negara</label>
                    <input name="negara" placeholder="Masukkan Negara" type="text"
                        class="form-control">
                      <small>Jika Orang Asing Sertakan Penjelasan</small>
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlSelect1">Agama</label>
                    <select class="form-control" id="exampleFormControlSelect1" name="agama">
                      <option>Pilih Agama</option>
                      <option value="Islam">Islam</option>
                      <option value="Kristen">Kristen</option>
                      <option value="Katolik">Katolik</option>
                      <option value="Hindu">Hindu</option>
                      <option value="Budha">Budha</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlSelect1">Status Perkawinan</label>
                    <select class="form-control" id="exampleFormControlSelect1" name="status">
                      <option>Pilih Status</option>
                      <option value="Belum Kawin">Belum Kawin</option>
                      <option value="Kawin">Kawin</option>
                      <option value="Cerai Hidup">Cerai Hidup</option>
                      <option value="Cerai Mati">Cerai Mati</option>
                    </select>
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Pekerjaan</label>
                    <input name="pekerjaan" placeholder="Masukkan Pekerjaan" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlSelect1">Pendidikan</label>
                    <select class="form-control" id="exampleFormControlSelect1" name="pendidikan">
                      <option>Pilih Pendidikan</option>
                      <option value="Tidak Tamat SD">Tidak Tamat SD</option>
                      <option value="SD">SD</option>
                      <option value="SMP">SMP</option>
                      <option value="SMA">SMA</option>
                      <option value="DI-IV/S1/S2">DI-IV/S1/S2</option>
                    </select>
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Dusun</label>
                    <input name="dusun" placeholder="Masukkan Nama Dusun" type="text" class="form-control">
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
                    <label for="examplePassword" class="">Nomor NIK</label>
                    <input name="nik" placeholder="Masukkan Nomor NIK" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Nomor KK</label>
                    <input name="kk" placeholder="Masukkan Nomor KK" type="text" class="form-control">
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Pindah Ke</label>
                    <div class="form-row">
                      <div class="col">
                        <input type="text" name="dusunp" class="form-control" placeholder="Dusun">
                      </div>
                      <div class="col">
                        <input type="text" name="rtp" class="form-control" placeholder="RT">
                      </div>
                      <div class="col">
                        <input type="text" name="rwp" class="form-control" placeholder="RW">
                      </div>
                      <div class="col">
                        <input type="text" name="desap" class="form-control" placeholder="Desa/Kelurahan">
                      </div>
                    </div>
                    <div class="form-row mt-3">
                      <div class="col">
                        <input type="text" name="kecp" class="form-control" placeholder="Kecamatan">
                      </div>
                      <div class="col">
                        <input type="text" name="kabp" class="form-control" placeholder="Kabupaten">
                      </div>
                      <div class="col">
                        <input type="text" name="provp" class="form-control" placeholder="Provinsi">
                      </div>
                    </div>
                  </div>
                  <div class="position-relative form-group">
                    <label for="examplePassword" class="">Tanggal Pindah</label>
                    <input name="tglp" placeholder="Masukkan Tanggal Pindah" type="text" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlTextarea1">Alasan Pindah</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="alasanp"
                      type="text"></textarea>
                  </div>
                  <div class="form-group">
                    <label for="">File Surat</label>
                    <input type="file" name="file" class="form-control">
                  </div>

                  <button class="mt-1 btn btn-primary" onclick="tambah()">Preview</button>
                </div>
              </div>
            </div>
          </div>
        </form>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript" src="assets/scripts/main.js"></script>
  <script src="assets/js/jquery-1.8.3.js"></script>
  <script src="assets/js/bootstrap.js"></script>
  <script src="assets/script-surat/date.js"></script>
  <script src="assets/script-surat/suratpindah.js"></script>
  <script src="variabel.js"></script>

</body>

</html>
