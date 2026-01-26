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
            margin-bottom: 1cm;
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
                transform: scale(.98);
                vertical-align: top;
                margin: auto;
            }

            #tabel * {
                visibility: visible;
            }

        }

        .container {
            margin-top: 1.59cm;
            margin-left: 2.54cm;
            margin-bottom: 2.54cm;
            margin-right: 0;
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

        ul.a {
            list-style-position: outside;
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
            padding: 0px 1px;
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
            padding: 0px 1px;
            word-break: normal;
        }

        .tg .tg-91w8 {
            border-color: inherit;
            font-size: 10px;
            text-align: center;
            vertical-align: top
        }

        .tg .tg-l6li {
            border-color: inherit;
            font-size: 10px;
            text-align: left;
            vertical-align: top
        }

        .tg .tg-eshq {
            border-color: #000000;
            font-size: 10px;
            text-align: left;
            vertical-align: top
        }

        .tg .tg-fw9u {
            border-color: inherit;
            font-size: 10px;
            text-align: center;
            text-decoration: underline;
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
        <hr class="garis mt-minus" align="left" style="border-color: black;margin-top: -20px;">
        <br>
        <br>

        <div class="jenissurat font " style="margin-top: -25px;">
            <span class="judulsurat">SURAT KETERANGAN MISKIN</span>
            <hr width="300px" style="margin-top: -5px; margin-bottom: -1px;">
            <span style="font-size: 14px;white-space: pre-wrap;">Nomor :300/   /430.11.11.5/<span id="tahun"></span></span>
        </div>
        <br>
        <br>
        <br>
        <div style="width: 600px;margin: 0;">
            <p class="font"
                style="margin-top: -50px; text-indent: 40px; line-height: 1; font-size: 14px; text-align: justify;">Yang
                bertanda tangan dibawah ini :
            </p>
        </div>
        <table class="font" style="font-size: 14px; margin-top: -10px">
            <tr>
                <td class="" width="220px">Nama</td>
                <td class="" id="nama">:</td>
            </tr>
            <tr>
                <td class="" width="220px">Nama Kepala Keluarga</td>
                <td class="" id="namakk">:</td>
            </tr>
            <tr>
                <td class="">No. Kartu Keluarga</td>
                <td class="" id="kk">:</td>
            </tr>
            <tr>
                <td class="">NIK</td>
                <td class="" id="nik">:</td>
            </tr>
            <tr>
                <td class="" style="vertical-align:top;">Alamat</td>
                <td class="" id="alamat">:</td>
            </tr>
            <tr>
                <td class="">Desa</td>
                <td class="" id="desa">:</td>
            </tr>
            <tr>
                <td class="">Kecamatan</td>
                <td class="" id="kec">:</td>
            </tr>
        </table>
        <div style="width: 600px;margin-top: -10px;">
            <p class="font" style=" line-height: 1;margin-top: 10px; font-size: 14px;text-align: justify;">Orang
                tersebut diatas benar –
                benar sebagai penduduk keluarga tidak mampu ; berdasarkan penilaian sesuai indicator/criteria keluarga
                miskin sebagaimana tersebut di bawah ini :
            </p>
        </div>
        <table class="tg" style="table-layout: fixed; width: 407px; margin-top: -10px;">
            <colgroup>
                <col style="width: 31px">
                <col style="width: 116px">
                <col style="width: 155px">
                <col style="width: 47px">
                <col style="width: 58px">
            </colgroup>
            <thead>
                <tr>
                    <th class="tg-fw9u">No</th>
                    <th class="tg-91w8">Indikator</th>
                    <th class="tg-91w8">Kriteria</th>
                    <th class="tg-91w8">Ya</th>
                    <th class="tg-91w8">Tidak</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="tg-91w8">1</td>
                    <td class="tg-l6li">Luas lantai rumah</td>
                    <td class="tg-l6li"><span style="text-decoration:underline">&lt;</span> 40 m 2</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
                <tr>
                    <td class="tg-91w8">2</td>
                    <td class="tg-l6li">Dinding Rumah</td>
                    <td class="tg-l6li">Bambu/ tembok tanpa plester</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
                <tr>
                    <td class="tg-91w8">3</td>
                    <td class="tg-l6li">Jenis lantai rumah</td>
                    <td class="tg-l6li">Tanah/ Plester semen</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
                <tr>
                    <td class="tg-91w8">4</td>
                    <td class="tg-l6li">Penerangan rumah</td>
                    <td class="tg-l6li">Lampu teplok/Listrik saluran</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
                <tr>
                    <td class="tg-91w8">5</td>
                    <td class="tg-l6li">Sumber Air Basah</td>
                    <td class="tg-l6li">Sungai/ Sumber/ Sumur</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
                <tr>
                    <td class="tg-91w8">6</td>
                    <td class="tg-l6li">Tabungan/ Simpanan</td>
                    <td class="tg-l6li">Nilainya &lt; Rp. 1.000.000</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
                <tr>
                    <td class="tg-91w8">7</td>
                    <td class="tg-l6li">Pekerjaan</td>
                    <td class="tg-l6li">Tidak bekerja/ tenaga kasar</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
                <tr>
                    <td class="tg-91w8">8</td>
                    <td class="tg-l6li">Jamban Keluarga</td>
                    <td class="tg-eshq">Tak punya jamban</td>
                    <td class="tg-l6li"></td>
                    <td class="tg-l6li"></td>
                </tr>
            </tbody>
        </table>
        <p class="font">Catatan</p>
        <p class="font" style="line-height: 1; margin-top: -17px;">Beri tanda ( √ ) pada kolom ya, bila indikator dan
            criteria sesuai dg penilaian</p>
        <div style="margin-left: 15px;">
            <ul class="a">
                <li class="font" style="margin-top: -15px;">Termasuk keluarga miskin bila terdapat minimal 5 indikator /
                    criteria yg diberi tanda (√ )</li>
                <li class="font" style="width: 600px;margin-top: -5px;line-height: 1;">Surat Keterangan ini dibuat untuk
                    persyaratan
                    permohonan gratis / keringanan biaya perawatan dan pengobatan.</li>
                <li class="font"
                    style="width: 560px;line-height: 1;list-style: none;margin-top: 5px; text-align: justify;"> Demikian
                    SKM ini
                    dibuat dengan sebenarnya,dan apabila ternyata terbukti tidak benar maka saya selaku
                    Kepala Desa / Kelurahan sanggup mengganti biaya pengobatan yang telah dikeluarkan oleh RS. Dr.
                    SOEBANDI
                    Bondowoso.
                </li>
            </ul>
        </div>

        <div style="width: 600px;margin-top: -20px;">
            <div style="width: 200px; text-align: center; float: right;">
                <p class="font" style="font-size: 14px;" id="tgl"></p>
                <p class="font" style="font-size: 14px; margin-top: -20px;">LURAH TAMANSARI</p>
                <br>
                <br>
                <br>
                <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;" id="kades"></p>
                <p class="font" style="font-size: 12px; margin-top: -15px; margin-top: -25px;">Penata Tk. I</p>
                <p class="font" style="font-size: 12px; margin-top: -15px; margin-top: -25px;">NIP. 19640513 198701 1 003SABBIT </p>
            </div>
        </div>
        <div style="width: 600px;margin-top: -20px;">
            <div style="width: 200px; text-align: center; ">
                <p class="font" style="font-size: 14px;">Saksi - Saksi</p>
                <p class="font" style="font-size: 14px; margin-top: -20px;">Kepala Dusun Tamansari</p>
                <br>
                <br>
                <br>
                <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;">
                </p>
            </div>
        </div>
        <div style="width: 600px; text-align: center;">
            <div style="width: 200px; margin: auto; ">
                <p class="font" style="font-size: 14px;">Saksi - Saksi</p>
                <p class="font" style="font-size: 14px; margin-top: -20px;">Kepala Dusun Tamansari</p>
                <br>
                <br>
                <br>
                <p class="font" style="font-size: 14px; font-weight: bold; text-decoration: underline;">
                </p>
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
                                <div>Surat Keterangan Miskin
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
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Nama Kepala Keluarga</label>
                                        <input name="namakk" placeholder="Masukkan Nama Kepala Keluarga" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">No. Kartu Keluarga</label>
                                        <input name="kk" placeholder="Masukkan Nomor KK" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">NIK</label>
                                        <input name="nik" placeholder="Masukkan Nomor Induk Keluarga" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Alamat</label>
                                        <input name="alamat" placeholder="Masukkan Alamat" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Desa</label>
                                        <input name="desa" placeholder="Masukkan Desa" type="text" class="form-control">
                                    </div>
                                    <div class="position-relative form-group">
                                        <label for="examplePassword" class="">Kecamatan</label>
                                        <input name="kec" placeholder="Masukkan Kecamatan" type="text" class="form-control">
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
    <script src="assets/script-surat/suratskm.js"></script>
    <script src="variabel.js"></script>
</body>

</html>
