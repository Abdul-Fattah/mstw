<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\DoctorSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="doctor-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

<div class="row">
        <div class="col-md-4">

    <!-- <?= $form->field($model, 'id') ?> -->

    <?= $form->field($model, 'personal') ?>

        </div>
        <div class="col-md-4">

    <?= $form->field($model, 'disability') ?>
        </div>
        <div class="col-md-4">

    <!-- <?= $form->field($model, 'final_diagnosis') ?> -->

    <?= $form->field($model, 'reviewed') ?>
        </div>
</div>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
