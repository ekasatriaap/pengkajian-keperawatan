<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\DataForm $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="data-form-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_form')->textInput(['type' => 'number']) ?>

    <?= $form->field($model, 'id_registrasi')->textInput(['type' => 'number', 'value' => $registrasi['id_registrasi'], 'readOnly' => true]) ?>

    <?php
    $data = $model->data ? json_decode($model->data, true) : [];
    ?>

    <div class="form-group">
        <?= Html::label("Poliklinik", "poliklinik") ?>
        <?= Html::textInput('data[poliklinik]', $data['poliklinik'] ?? '', ['class' => 'form-control', 'id' => 'poliklinik']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Cara Masuk", "cara-masuk") ?>
        <?= Html::radioList('data[cara_masuk]', $data['cara_masuk'] ?? '', ['Jalan Tanpa Bantuan' => 'Jalan Tanpa Bantuan', 'Kursi Tanpa Bantuan' => 'Kursi Tanpa Bantuan', 'Tempat Tidur Dorong' => 'Tempat Tidur Dorong', 'Lain-lain' => 'Lain-lain'], ['class' => 'form-control', 'id' => 'cara-masuk']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Anamnesis Alergi", "anamnesis") ?>
        <?= Html::radioList('data[anamnesis]', $data['anamnesis'] ?? '', ['Autoanamnesis' => 'Autoanamnesis', 'Aloanamnesis' => 'Aloanamnesis'], ['class' => 'form-control', 'id' => 'anamnesis']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Diperoleh", "diperoleh") ?>
        <?= Html::textInput('data[diperoleh]', $data['diperoleh'] ?? '', ['class' => 'form-control', 'id' => 'diperoleh']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Hubungan", "hubungan") ?>
        <?= Html::textInput('data[hubungan]', $data['hubungan'] ?? '', ['class' => 'form-control', 'id' => 'hubungan']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Keluhan Utama Saat Ini", "keluhan") ?>
        <?= Html::textInput('data[keluhan]', $data['keluhan'] ?? '', ['class' => 'form-control', 'id' => 'keluhan']) ?>
    </div>

    <h3>Pemeriksaan Fisik</h3>
    <div class="form-group">
        <?= Html::label("Keadaan Umum", "keadaan-umum") ?>
        <?= Html::radioList('data[keadaan_umum]', $data['keadaan_umum'] ?? '', ['Tidak Tampak Sakit' => 'Tidak Tampak Sakit', 'Sakit Ringan' => 'Sakit Ringan', 'Sedang' => 'Sedang', 'Berat' => 'Berat'], ['class' => 'form-control', 'id' => 'keadaan-umum']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Warna Kulit", "warna-kulit") ?>
        <?= Html::radioList('data[warna_kulit]', $data['warna_kulit'] ?? '', ['Normal' => 'Normal', 'Sianosis' => 'Sianosis', 'Pucat' => 'Pucat', 'Kemerahan' => 'Kemerahan'], ['class' => 'form-control', 'id' => 'warna-kulit']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Kesadaran", "kesadaran") ?>
        <?= Html::radioList('data[kesadaran]', $data['kesadaran'] ?? '', ['Compos Mentis' => 'Compos Mentis', 'Apatis' => 'Apatis', 'Somnolent' => 'Somnolent', 'Sopor' => 'Sopor', 'Soporokoma' => 'Soporokoma', 'Koma' => 'Koma'], ['class' => 'form-control', 'id' => 'kesadaran']) ?>
    </div>
    <legend>Tanda Vital</legend>
    <div class="form-group">
        <?= Html::label("TD", "tanda_vital_td") ?>
        <?= Html::textInput('data[tanda_vital_td]', $data['tanda_vital_td'] ?? '', ['class' => 'form-control', 'id' => 'tanda_vital_td']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("P", "tanda_vital_p") ?>
        <?= Html::textInput('data[tanda_vital_p]', $data['tanda_vital_p'] ?? '', ['class' => 'form-control', 'id' => 'tanda_vital_p']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("N", "tanda_vital_n") ?>
        <?= Html::textInput('data[tanda_vital_n]', $data['tanda_vital_n'] ?? '', ['class' => 'form-control', 'id' => 'tanda_vital_n']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("S", "tanda_vital_s") ?>
        <?= Html::textInput('data[tanda_vital_s]', $data['tanda_vital_s'] ?? '', ['class' => 'form-control', 'id' => 'tanda_vital_s']) ?>
    </div>

    <legend>Fungsional</legend>
    <div class="form-group">
        <?= Html::label("Alat Bantu", "fungsional_alat_bantu") ?>
        <?= Html::textInput('data[fungsional_alat_bantu]', $data['fungsional_alat_bantu'] ?? '', ['class' => 'form-control', 'id' => 'fungsional_alat_bantu']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Prothesa", "fungsional_prothesa") ?>
        <?= Html::textInput('data[fungsional_prothesa]', $data['fungsional_prothesa'] ?? '', ['class' => 'form-control', 'id' => 'fungsional_prothesa']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Cacat Tubuh", "fungsional_cacat_tubuh") ?>
        <?= Html::textInput('data[fungsional_cacat_tubuh]', $data['fungsional_cacat_tubuh'] ?? '', ['class' => 'form-control', 'id' => 'fungsional_cacat_tubuh']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("ADL", "fungsional_cacat_adl") ?>
        <?= Html::radioList('data[fungsional_cacat_adl]', $data['fungsional_cacat_adl'] ?? '', ['Mandiri' => 'Mandiri', 'Dibantu' => 'Dibantu'], ['class' => 'form-control', 'id' => 'fungsional_cacat_adl']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Riwayat Jatuh", "fungsional_cacat_riwayat_jatuh") ?>
        <?= Html::radioList('data[fungsional_cacat_riwayat_jatuh]', $data['fungsional_cacat_riwayat_jatuh'] ?? '', ['+' => '+', '-' => '-'], ['class' => 'form-control', 'id' => 'fungsional_cacat_riwayat_jatuh']) ?>
    </div>

    <legend>Antrapometri</legend>
    <div class="form-group">
        <?= Html::label("Berat Badan (KG)", "antrapometri_berat_badan") ?>
        <?= Html::textInput('data[antrapometri_berat_badan]', $data['antrapometri_berat_badan'] ?? '', ['class' => 'form-control', "type" => "number", 'id' => 'antrapometri_berat_badan']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Tinggi Badan (CM)", "antrapometri_tinggi_badan") ?>
        <?= Html::textInput('data[antrapometri_tinggi_badan]', $data['antrapometri_tinggi_badan'] ?? '', ['class' => 'form-control', "type" => "number", 'id' => 'antrapometri_tinggi_badan']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Panjang Badan (PB)", "antrapometri_panjang_badan") ?>
        <?= Html::textInput('data[antrapometri_panjang_badan]', $data['antrapometri_panjang_badan'] ?? '', ['class' => 'form-control', "type" => "number", 'id' => 'antrapometri_panjang_badan']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Lingkar Kepala (LK)", "antrapometri_lingkar_kepala") ?>
        <?= Html::textInput('data[antrapometri_lingkar_kepala]', $data['antrapometri_lingkar_kepala'] ?? '', ['class' => 'form-control', "type" => "number", 'id' => 'antrapometri_lingkar_kepala']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("IMT", "antrapometri_imt") ?>
        <?= Html::textInput('data[antrapometri_imt]', $data['antrapometri_imt'] ?? '', ['class' => 'form-control', "type" => "number", "readOnly" => true, 'id' => 'antrapometri_imt']) ?>
    </div>
    <code>Catatan: PB & LK Khusus Pediatri</code>
    <br>

    <div class="form-group">
        <?= Html::label("Status Gizi", "status_gizi") ?>
        <?= Html::radioList('data[status_gizi]', $data['status_gizi'] ?? '', ["Ideal" => "Ideal", "Kurang" => "Kurang", "Obesitas/Overweight" => "Obesitas/Overweight"], ['class' => 'form-control', 'id' => 'status_gizi']) ?>
    </div>

    <div class="form-group">
        <?= Html::label("Riwayat Penyakit Sekarang", 'riwayat_penyakit_sekarang') ?>
        <?= Html::textInput('data[riwayat_penyakit_sekarang]', $data['riwayat_penyakit_sekarang'] ?? '', ['class' => 'form-control', 'id' => 'riwayat_penyakit_sekarang']) ?>
    </div>

    <div class="form-group">
        <?= Html::label("Riwayat Penyakit Sebelumnya", "riwayat_penyakit_sebelumnya") ?>
        <?= Html::radioList('data[riwayat_penyakit_sebelumnya]', $data['riwayat_penyakit_sebelumnya'] ?? '', ["DM" => "DM", "Hipertensi" => "Hipertensi", "Jantung" => "Jantung", "Lain-lain" => "Lain-lain"], ['class' => 'form-control', 'id' => 'riwayat_penyakit_sebelumnya']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Riwayat Penyakit", "riwayat_penyakit") ?>
        <?= Html::radioList('data[riwayat_penyakit]', $data['riwayat_penyakit'] ?? '', ["Tidak" => "Tidak", "Ya" => "Ya"], ['class' => 'form-control', 'id' => 'riwayat_penyakit']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Riwayat Penyakit Keluarga", "riwayat_penyakit_keluarga") ?>
        <?= Html::textInput('data[riwayat_penyakit_keluarga]', $data['riwayat_penyakit_keluarga'] ?? '', ['class' => 'form-control', 'id' => 'riwayat_penyakit_keluarga']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Riwayat Operasi", "riwayat_operasi") ?>
        <?= Html::radioList('data[riwayat_operasi]', $data['riwayat_operasi'] ?? '', ['Tidak' => 'Tidak', 'Ya' => 'Ya'], ['class' => 'form-control', 'id' => 'riwayat_operasi']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Nama Operasi", "nama_operasi") ?>
        <?= Html::textInput('data[nama_operasi]', $data['nama_operasi'] ?? '', ['class' => 'form-control', 'id' => 'nama_operasi']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Tahun Operasi?", "tahun_operasi") ?>
        <?= Html::textInput('data[tahun_operasi]', $data['tahun_operasi'] ?? '', ['class' => 'form-control', 'id' => 'tahun_operasi', 'type' => 'number', 'min' => '1900', 'max' => date('Y')]) ?>
    </div>

    <div class="form-group">
        <?= Html::label("Riwayat Pernah Dirawat Di RS", "riwayat_rawat_inap") ?>
        <?= Html::radioList('data[riwayat_rawat_inap]', $data['riwayat_rawat_inap'] ?? '', ['Tidak' => 'Tidak', 'Ya' => 'Ya'], ['class' => 'form-control', 'id' => 'riwayat_rawat_inap']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Nama Penyakit", "nama_penyakit_rawat_inap") ?>
        <?= Html::textInput('data[nama_penyakit_rawat_inap]', $data['nama_penyakit_rawat_inap'] ?? '', ['class' => 'form-control', 'id' => 'nama_penyakit_rawat_inap']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Tahun Rawat Inap?", "tahun_rawat_inap") ?>
        <?= Html::textInput('data[tahun_rawat_inap]', $data['tahun_rawat_inap'] ?? '', ['class' => 'form-control', 'id' => 'tahun_rawat_inap', 'type' => 'number', 'min' => '1900', 'max' => date('Y')]) ?>
    </div>

    <h3>Pengkajian Resiko Jatuh</h3>
    <div class="form-group">
        <?= Html::label("Riwayat jatuh yang baru atau dalam 3 bulan terakhir", "riwayat_jatuh") ?>
        <?= Html::radioList('data[riwayat_jatuh]', $data['riwayat_jatuh'] ?? '', ['Tidak' => 'Tidak', 'Ya' => 'Ya'], ['class' => 'form-control', 'id' => 'riwayat_jatuh']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Diagnosa medis sekunder > 1", "diagnosa_medis_sekunder") ?>
        <?= Html::radioList('data[diagnosa_medis_sekunder]', $data['diagnosa_medis_sekunder'] ?? '', ['Tidak' => 'Tidak', 'Ya' => 'Ya'], ['class' => 'form-control', 'id' => 'diagnosa_medis_sekunder']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Alat bantu jalan", "alat_bantu_jalan") ?>
        <?= Html::radioList('data[alat_bantu_jalan]', $data['alat_bantu_jalan'] ?? '', ['mandiri' => 'Mandiri, bedrets, dibantu perawat, kursi roda', 'penopang' => 'Penopang, tongkat/walker', 'mencengkram' => 'Mencengkram furniture/sesuatu untuk topangan'], ['class' => 'form-control', 'id' => 'alat_bantu_jalan']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Ad akses IV atau terapi heparin lock", "akses_iv") ?>
        <?= Html::radioList('data[akses_iv]', $data['akses_iv'] ?? '', ['Tidak' => 'Tidak', 'Ya' => 'Ya'], ['class' => 'form-control', 'id' => 'akses_iv']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Cara berjalan/berpindah", "cara_berjalan") ?>
        <?= Html::radioList('data[cara_berjalan]', $data['cara_berjalan'] ?? '', ['normal' => 'Normal', 'lemah' => 'Lemah, langkah diseret', 'terganggu' => 'Terganggu, perlu bantuan, keseimbangan buruk'], ['class' => 'form-control', 'id' => 'cara_berjalan']) ?>
    </div>
    <div class="form-group">
        <?= Html::label("Status Mental", "status_mental") ?>
        <?= Html::radioList('data[status_mental]', $data['status_mental'] ?? '', ['sesuai' => 'Orientasi sesuai kemampuan diri', 'lupa_keterbatasan' => 'Lupa keterbatasan diri'], ['class' => 'form-control', 'id' => 'status_mental']) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bbInput = document.getElementById('antrapometri_berat_badan');
        const tbInput = document.getElementById('antrapometri_tinggi_badan');
        const imtInput = document.getElementById('antrapometri_imt');

        bbInput.addEventListener('change', calculateIMT);
        tbInput.addEventListener('change', calculateIMT);

        function calculateIMT() {
            const bb = parseFloat(bbInput.value);
            const tb = parseFloat(tbInput.value) / 100;
            const bmi = bb / (tb * tb);
            imtInput.value = bmi.toFixed(2);
        }
    });
</script>