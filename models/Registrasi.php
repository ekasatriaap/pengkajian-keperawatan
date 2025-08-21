<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "registrasi".
 *
 * @property int $id_registrasi
 * @property int|null $no_registrasi
 * @property int|null $no_rekam_medis
 * @property string|null $nama_pasien
 * @property string|null $tanggal_lahir
 * @property int|null $nik
 * @property int|null $create_by
 * @property string|null $create_time_at
 * @property int|null $update_by
 * @property string|null $update_time_at
 */
class Registrasi extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'registrasi';
    }
    public static function primaryKey()
    {
        return ['id_registrasi'];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['no_registrasi', 'no_rekam_medis', 'nama_pasien', 'tanggal_lahir', 'nik', 'create_by', 'create_time_at', 'update_by', 'update_time_at'], 'default', 'value' => null],
            [['no_registrasi', 'no_rekam_medis', 'nik', 'create_by', 'update_by'], 'default', 'value' => null],
            [['no_registrasi', 'no_rekam_medis', 'nik', 'create_by', 'update_by'], 'integer'],
            [['nama_pasien'], 'string'],
            [['tanggal_lahir', 'create_time_at', 'update_time_at'], 'safe'],
            [['no_rekam_medis', 'no_registrasi'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'no_registrasi' => 'No Registrasi',
            'no_rekam_medis' => 'No Rekam Medis',
            'nama_pasien' => 'Nama Pasien',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nik' => 'Nik',
            'create_by' => 'Create By',
            'create_time_at' => 'Create Time At',
            'update_by' => 'Update By',
            'update_time_at' => 'Update Time At',
        ];
    }

    public function getDataForm()
    {
        return $this->hasOne(DataForm::className(), ['id_registrasi' => 'id_registrasi']);
    }
}
