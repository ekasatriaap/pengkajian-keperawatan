<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\DataForm $model */

$this->title = $model->id_form_data;
$this->params['breadcrumbs'][] = ['label' => 'Registrasis', 'url' => ['registrasi/index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="data-form-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_form_data' => $model->id_form_data], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_form_data' => $model->id_form_data], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    <?php
    $data = json_decode($model->data);
    $attributes = [
        'id_form_data',
        'id_form',
        'id_registrasi',
        'create_by',
        'update_by',
        'create_time_at',
        'update_time_at',
    ];
    foreach ($data as $key => $value) {
        $attributes[] = [
            'label' => strtoupper(str_replace('_', ' ', $key)),
            'value' => $value,
        ];
    }

    ?>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => $attributes,
    ]) ?>

</div>