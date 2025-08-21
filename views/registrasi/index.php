<?php

use app\models\Registrasi;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RegistrasiSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Registrasis';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="registrasi-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Registrasi', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>
    <?= Yii::$app->session->getFlash('error'); ?>
    <?= Yii::$app->session->getFlash('success'); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_registrasi',
            'no_registrasi',
            'no_rekam_medis',
            'nama_pasien',
            'tanggal_lahir',
            //'nik',
            //'create_by',
            //'create_time_at',
            //'update_by',
            //'update_time_at',
            [
                'class' => ActionColumn::className(),
                'template' => '{input} {edit} {delete} {print}',
                'buttons' => [
                    'input' => function ($url, $model, $key) {
                        return Html::a('Input', Url::to(['data-form/create', 'id_registrasi' => $model->id_registrasi]), ['class' => 'btn btn-sm btn-primary']);
                    },
                    'edit' => function ($url, $model, $key) {
                        return Html::a('Edit', Url::to(['data-form/update', 'id_form_data' => $model->dataForm ? $model->dataForm->id_form_data : '']), ['class' => 'btn btn-sm btn-warning']);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('Delete', Url::to(['data-form/delete', 'id_form_data' => $model->dataForm ? $model->dataForm->id_form_data : '']), [
                            'class' => 'btn btn-sm btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this item?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                    'print' => function ($url, $model, $key) {
                        return Html::a('Print', Url::to(['data-form/print', 'id_form_data' => $model->dataForm ? $model->dataForm->id_form_data : '']), ['class' => 'btn btn-sm btn-secondary']);
                    }
                ],
            ],
        ],
    ]); ?>


</div>