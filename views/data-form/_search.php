<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\DataFormSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="data-form-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_form_data') ?>

    <?= $form->field($model, 'id_form') ?>

    <?= $form->field($model, 'id_registrasi') ?>

    <?= $form->field($model, 'data') ?>

    <?= $form->field($model, 'is_delete')->checkbox() ?>

    <?php // echo $form->field($model, 'create_by') 
    ?>

    <?php // echo $form->field($model, 'update_by') 
    ?>

    <?php // echo $form->field($model, 'create_time_at') 
    ?>

    <?php // echo $form->field($model, 'update_time_at') 
    ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>