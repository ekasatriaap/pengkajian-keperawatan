<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Pengkajian Keperawatan</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
    }

    .header {
      text-align: center;
      margin-bottom: 10px;
    }

    .header img {
      height: 60px;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      margin-bottom: 10px;
    }

    td,
    th {
      border: 1px solid #000;
      padding: 4px;
      vertical-align: top;
    }

    .no-border td {
      border: none;
    }

    .bordertop td {
      border: 1px solid #000;
    }

    .borderbottom td {
      border: 1px solid #000;
    }

    .borderright td {
      border: 1px solid #000;
    }

    .borderleft td {
      border: 1px solid #000;
    }

    .section-title {
      font-weight: bold;
      margin-top: 10px;
    }

    .checkbox {
      margin-right: 10px;
    }

    .center {
      text-align: center;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <table class="no-border">
    <tr>
      <td style="text-align: center;" colspan="2">
        <img src="BIGS-LOGO.png" style="height: 200px;" alt="Logo"><br>
      </td>
    </tr>
    <tr>
      <td style="text-align: right;width: 50%;">
        <h3 style="text-align:center;">PENGKAJIAN KEPERAWATAN<br />POLIKLINIK KEBIDANAN</h3>
      </td>
      <td style="text-align: left;">
        <strong>Nama Lengkap :</strong> <?= $data_form->registrasi->nama_pasien ?? '' ?> <br>
        <strong>Tanggal Lahir :</strong> <?= date('d-M-Y', strtotime($data_form->registrasi->tanggal_lahir)) ?? '' ?> <br>
        <strong>No. RM :</strong> <?= $data_form->registrasi->no_rekam_medis ?? '' ?>
      </td>
    </tr>
  </table>

  <!-- Tanggal -->
  <table class="no-border">
    <tr>
      <td style="width: 20%;">Tanggal Pengkajian</td>
      <td>: <?= date('d-M-Y', strtotime($data_form->create_time_at)) ?? '' ?> </td>
    </tr>
    <tr>
      <td>Jam </td>
      <td>: <?= date('H:i', strtotime($data_form->create_time_at)) ?? '' ?></td>
    </tr>
    <tr>
      <td>Poliklinik </td>
      <td>: <?= $data['poliklinik'] ?? '' ?></td>
    </tr>
  </table>

  <!-- Bagian 1 -->
  <div class="section-title" style="background-color: grey;">Pengkajian saat datang</div>
  <table class="no-border">
    <tr>
      <td style="width:30%;">1. Cara masuk</td>
      <td>
        <input type="checkbox" class="checkbox" <?= $data['cara_masuk'] == 'Jalan Tanpa Bantuan' ? 'checked="checked"' : '' ?>> Jalan Tanpa Bantuan
        <input type="checkbox" class="checkbox" <?= $data['cara_masuk'] == 'Kursi Tanpa Bantuan' ? 'checked="checked"' : '' ?>> Kursi Tanpa Bantuan
        <input type="checkbox" class="checkbox" <?= $data['cara_masuk'] == 'Tempat Tidur Dorong' ? 'checked="checked"' : '' ?>> Tempat Tidur Dorong
        <input type="checkbox" class="checkbox" <?= $data['cara_masuk'] == 'Lain-lain' ? 'checked="checked"' : '' ?>> Lain-lain
      </td>
    </tr>
    <tr>
      <td>2. Anamnesis Alergi</td>
      <td>
        <input type="checkbox" class="checkbox" <?= $data['anamnesis'] == 'Autoanamnesis' ? 'checked="checked"' : '' ?>> Autoanamnesis
        <input type="checkbox" class="checkbox" <?= $data['anamnesis'] == 'Aloanamnesis' ? 'checked="checked"' : '' ?>> Aloanamnesis
        Diperoleh: <?= $data['diperoleh'] ?? '' ?>
        Hubungan: <?= $data['hubungan'] ?? '' ?>
      </td>
    </tr>
    <tr>
      <td>3. Keluhan utama saat ini</td>
      <td>: <?= $data['keluhan'] ?? '' ?></td>
    </tr>
    <tr>
      <td>4. Pemeriksaan fisik:</td>
    </tr>
    <tr>
      <td>a. Keadaan Umum</td>
      <td>
        <input type="checkbox" class="checkbox" <?= $data['keadaan_umum'] == 'Tidak Tampak Sakit' ? 'checked="checked"' : '' ?>> Tidak Tampak Sakit
        <input type="checkbox" class="checkbox" <?= $data['keadaan_umum'] == 'Sakit Ringan' ? 'checked="checked"' : '' ?>> Sakit Ringan
        <input type="checkbox" class="checkbox" <?= $data['keadaan_umum'] == 'Sedang' ? 'checked="checked"' : '' ?>> Sedang
        <input type="checkbox" class="checkbox" <?= $data['keadaan_umum'] == 'Berat' ? 'checked="checked"' : '' ?>> Berat
      </td>
    </tr>
    <tr>
      <td>b. Warna Kulit</td>
      <td>
        <input type="checkbox" class="checkbox" <?= $data['warna_kulit'] == 'Normal' ? 'checked="checked"' : '' ?>> Normal
        <input type="checkbox" class="checkbox" <?= $data['warna_kulit'] == 'Sianosis' ? 'checked="checked"' : '' ?>> Sianosis
        <input type="checkbox" class="checkbox" <?= $data['warna_kulit'] == 'Pucat' ? 'checked="checked"' : '' ?>> Pucat
        <input type="checkbox" class="checkbox" <?= $data['warna_kulit'] == 'Kemerahan' ? 'checked="checked"' : '' ?>> Kemerahan
      </td>
    </tr>
  </table>

  <table>
    <tr>
      <td class="bordertop borderleft borderright">
        Kesadaran: <br />
        <input type="radio" class="checkbox" <?= $data['kesadaran'] == 'Compos Mentis' ? 'checked="checked"' : '' ?>> Compos Mentis <br />
        <input type="radio" class="checkbox" <?= $data['kesadaran'] == 'Apatis' ? 'checked="checked"' : '' ?>> Apatis <br />
        <input type="radio" class="checkbox" <?= $data['kesadaran'] == 'Somnolent' ? 'checked="checked"' : '' ?>> Somnolent <br />
        <input type="radio" class="checkbox" <?= $data['kesadaran'] == 'Sopor' ? 'checked="checked"' : '' ?>> Sopor <br />
        <input type="radio" class="checkbox" <?= $data['kesadaran'] == 'Soporokoma' ? 'checked="checked"' : '' ?>> Soporokoma <br />
        <input type="radio" class="checkbox" <?= $data['kesadaran'] == 'Koma' ? 'checked="checked"' : '' ?>> Koma <br />
      </td>
      <td class="bordertop borderright">
        Tanda Vital: <br />
        TD: <?= $data['tanda_vital_td'] ?? '' ?> <br />
        P: <?= $data['tanda_vital_p'] ?? '' ?> <br />
        N: <?= $data['tanda_vital_n'] ?? '' ?> <br />
        S: <?= $data['tanda_vital_s'] ?? '' ?> <br />
      </td>
      <td class="bordertop borderright">
        Fungsional: <br />
        Alat Bantu: <?= $data['fungsional_alat_bantu'] ?? '' ?> <br />
        Prothesa: <?= $data['fungsional_prothesa'] ?? '' ?> <br />
        Cacat Tubuh: <?= $data['fungsional_cacat_tubuh'] ?? '' ?> <br />
        Cacat ADL: <?= $data['fungsional_cacat_adl'] ?? '' ?> <br />
        Riwayat Jatuh: <?= $data['fungsional_riwayat_jatuh'] ?? '' ?> <br />
      </td>
      <td class="bordertop borderright">
        Antrapometri: <br />
        Berat Badan: <?= $data['antrapometri_berat_badan'] ?? '' ?> Kg <br />
        Tinggi Badan: <?= $data['antrapometri_tinggi_badan'] ?? '' ?> Cm <br />
        Panjang Badan (PB): <?= $data['antrapometri_panjang_badan'] ?? '' ?> Cm <br />
        Lingkar Kepala (LK): <?= $data['antrapometri_lingkar_kepala'] ?? '' ?> Cm <br />
        IMT: <?= $data['antrapometri_imt'] ?? '' ?> <br />
        Catatan: PB & LK Khusus Pediatri
      </td>
    </tr>
  </table>

  <table class="no-border">
    <tr>
      <td>c. Status Gizi</td>
      <td colspan="2">
        <input type="checkbox" class="checkbox" <?= $data['status_gizi'] == 'Ideal' ? 'checked="checked"' : '' ?>> Ideal
        <input type="checkbox" class="checkbox" <?= $data['status_gizi'] == 'Kurang' ? 'checked="checked"' : '' ?>> Kurang
        <input type="checkbox" class="checkbox" <?= $data['status_gizi'] == 'Obesitas/Overweight' ? 'checked="checked"' : '' ?>> Obesitas/Overweight
      </td>
    </tr>
    <tr>
      <td>5. Riwayat Penyakit Sekarang</td>
      <td colspan="2"><?= $data['riwayat_penyakit_sekarang'] ?? '' ?></td>
    </tr>
    <tr>
      <td>6. Riwayat Penyakit Sebelumnya</td>
      <td colspan="2">
        <input type="checkbox" class="checkbox" <?= $data['riwayat_penyakit_sebelumnya'] == 'DM' ? 'checked="checked"' : '' ?>> DM
        <input type="checkbox" class="checkbox" <?= $data['riwayat_penyakit_sebelumnya'] == 'Hipertensi' ? 'checked="checked"' : '' ?>> Hipertensi
        <input type="checkbox" class="checkbox" <?= $data['riwayat_penyakit_sebelumnya'] == 'Jantung' ? 'checked="checked"' : '' ?>> Jantung
        <input type="checkbox" class="checkbox" <?= $data['riwayat_penyakit_sebelumnya'] == 'Lain-lain' ? 'checked="checked"' : '' ?>> Lain-lain
      </td>
    </tr>
    <tr>
      <td>7. Riwayat Penyakit </td>
      <td colspan="2">
        <input type="checkbox" class="checkbox" <?= $data['riwayat_penyakit'] == 'Tidak' ? 'checked="checked"' : '' ?>> Tidak
        <input type="checkbox" class="checkbox" <?= $data['riwayat_penyakit'] == 'Ya' ? 'checked="checked"' : '' ?>> Ya
      </td>
    </tr>
    <tr>
      <td>8. Riwayat Penyakit Keluarga</td>
      <td colspan="2">
        <?= $data['riwayat_penyakit_keluarga'] ?? '' ?>
      </td>
    </tr>
    <tr>
      <td>9. Riwayat Operasi</td>
      <td>
        <input type="checkbox" class="checkbox" <?= $data['riwayat_operasi'] == 'Tidak' ? 'checked="checked"' : '' ?>> Tidak
        <input type="checkbox" class="checkbox" <?= $data['riwayat_operasi'] == 'Ya' ? 'checked="checked"' : '' ?>> Ya
      </td>
      <td>
        Operasi Apa? <?= $data['nama_operasi'] ?? '' ?><br />
        Kapan? <?= $data['tahun_operasi'] ?? '' ?>
      </td>
    </tr>
    <tr>
      <td>10. Riwayat Pernah Dirawat Di RS</td>
      <td>
        <input type="checkbox" class="checkbox" <?= $data['riwayat_rawat_inap'] == 'Tidak' ? 'checked="checked"' : '' ?>> Tidak
        <input type="checkbox" class="checkbox" <?= $data['riwayat_rawat_inap'] == 'Ya' ? 'checked="checked"' : '' ?>> Ya
      </td>
      <td>
        Penyakit Apa? <?= $data['nama_penyakit_rawat_inap'] ?? '' ?><br />
        Kapan? <?= $data['tahun_rawat_inap'] ?? '' ?>
      </td>
    </tr>
  </table>

  15. Pengkajian resiko jatuh
  <div>
    <div style="float: left; width: 65%; padding: 0 10px">
      <table>
        <tr>
          <td style="font-weight: bold; width: 5%;" class="center">No</td>
          <td style="font-weight: bold;" class="center" colspan="2">Resiko</td>
          <td style="font-weight: bold; width: 10%;" class="center">Skala</td>
          <td style="font-weight: bold; width: 10%;" class="center">Hasil</td>
        </tr>
        <tr>
          <?php
          $riwayat_jatuh = isset($data['riwayat_jatuh']) && $data['riwayat_jatuh'] == 'Ya' ? 25 : 0;
          ?>
          <td class="center">1</td>
          <td colspan="2">
            Riwayat jatuh yang baru atau dalam 3 bulan terakhir
          </td>
          <td class="center">
            Tidak = 0 <br />
            Ya = 25
          </td>
          <td class="center">
            <?= $riwayat_jatuh ?>
          </td>
        </tr>
        <tr>
          <?php
          $diagnosa_medis = isset($data['diagnosa_medis_sekunder']) && $data['diagnosa_medis_sekunder'] == 'Ya' ? 15 : 0;
          ?>
          <td class="center">2</td>
          <td colspan="2">
            Diagnosa medis sekunder > 1
          </td>
          <td class="center">
            Tidak = 0 <br />
            Ya = 25
          </td>
          <td class="center">
            <?= $diagnosa_medis ?>
          </td>
        </tr>
        <tr>
          <?php
          $alat_bantu_jalan = isset($data['alat_bantu_jalan']) && (($data['alat_bantu_jalan'] == 'penopang') || ($data['alat_bantu_jalan'] == 'mencengkram')) ? 15 : 0;
          ?>
          <td class="center" rowspan="3">3</td>
          <td rowspan="3">Alat bantu jalan</td>
          <td>Mandiri, bedrets, dibantu perawat, kursi roda</td>
          <td class="center">
            0
          </td>
          <td rowspan="3" class="center"><?= $alat_bantu_jalan ?></td>
        </tr>
        <tr>
          <td>Penopang, tongkat/walker</td>
          <td class="center">15</td>
        </tr>
        <tr>
          <td>Mencengkram furniture/sesuatu untuk topangan</td>
          <td class="center">15</td>
        </tr>
        <tr>
          <?php
          $akses_iv = isset($data['akses_iv']) && $data['akses_iv'] == 'Ya' ? 20 : 0;
          ?>
          <td class="center">4</td>
          <td colspan="2">
            Ad akses IV atau terapi heparin lock
          </td>
          <td class="center">
            Tidak = 0 <br />
            Ya = 25
          </td>
          <td>
            <?= $akses_iv ?>
          </td>
        </tr>
        <tr>
          <?php
          $cara_berjalan =  0;
          if (isset($data['cara_berjalan']) && $data['cara_berjalan'] == 'lemah') $cara_berjalan = 10;
          if (isset($data['cara_berjalan']) && $data['cara_berjalan'] == 'terganggu') $cara_berjalan = 20;
          ?>
          <td class="center" rowspan="3">5</td>
          <td rowspan="3">
            Cara berjalan/berpindah
          </td>
          <td>Normal</td>
          <td>0</td>
          <td class="center" rowspan="3"><?= $cara_berjalan ?></td>
        </tr>
        <tr>
          <td>Lemah, langkah diseret</td>
          <td class="center">10</td>
        </tr>
        <tr>
          <td>Terganggu, perlu bantuan, keseimbangan buruk</td>
          <td class="center">20</td>
        </tr>
        <tr>
          <?php
          $status_mental = isset($data['status_mental']) && $data['status_mental'] == 'lupa_keterbatasan' ? 15 : 0;
          ?>
          <td class="center" rowspan="2">6</td>
          <td rowspan="2">Status Mental</td>
          <td>Orientasi sesuai kemampuan diri</td>
          <td class="center">0</td>
          <td rowspan="2" class="center"><?= $status_mental ?></td>
        </tr>
        <tr>
          <td>Lupa keterbatasan diri</td>
          <td class="center">15</td>
        </tr>
        <tr>
          <td class="center" colspan="4" style="font-weight: bold;">Nilai Total</td>
          <td class="center" style="font-weight: bold;">
            <?= ($riwayat_jatuh + $diagnosa_medis + $alat_bantu_jalan + $akses_iv + $cara_berjalan + $status_mental) ?>
          </td>
        </tr>
      </table>
    </div>
    <div style="float: left; width: 25%; padding: 0 10px">
      <table>
        <tr>
          <td style="font-weight: bold;" class="center">
            Tidak beresiko: 0-24 <br /> <br />
            Perawatan yang baik
          </td>
        </tr>
        <tr>
          <td style="font-weight: bold;" class="center">
            Resiko rendah: 25-44 <br /> <br />
            Lakukan intervensi jatuh standar
          </td>
        </tr>
        <tr>
          <td style="font-weight: bold;" class="center">
            Resiko tinggi: >= 45 <br /> <br />
            Lakukan intervensi jatuh resiko tinggi
          </td>
        </tr>
      </table>
    </div>
  </div>

  <div>
    <div style="float: left; width: 40%; padding: 0 10px">
      <table>
        <tr>
          <td colspan="2" class="center">Petugas</td>
        </tr>
        <tr>
          <td>Tanggal / pukul</td>
          <td>
            <?= date('d-M-Y H:i') ?>
          </td>
        </tr>
        <tr>
          <td>Nama lengkap</td>
          <td></td>
        </tr>
        <tr>
          <td style="height: 100px;">Tanda tangan</td>
          <td></td>
        </tr>
      </table>
    </div>
  </div>
</body>

</html>