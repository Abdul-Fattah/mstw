<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TreatmentSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="treatment-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'personal') ?>

    <?= $form->field($model, 'disability') ?>

    <?= $form->field($model, 'has_complications') ?>

    <?= $form->field($model, 'complications_notes') ?>

    <?php // echo $form->field($model, 'had_surgery_last_six_months') ?>

    <?php // echo $form->field($model, 'surgery_notes') ?>

    <?php // echo $form->field($model, 'has_attending_doctor') ?>

    <?php // echo $form->field($model, 'doctor_name') ?>

    <?php // echo $form->field($model, 'doctor_address') ?>

    <?php // echo $form->field($model, 'doctor_phone') ?>

    <?php // echo $form->field($model, 'attending_doctor_notes') ?>

    <?php // echo $form->field($model, 'takes_medications') ?>

    <?php // echo $form->field($model, 'medications_notes') ?>

    <?php // echo $form->field($model, 'has_chronic_conditions') ?>

    <?php // echo $form->field($model, 'chronic_conditions_notes') ?>

    <?php // echo $form->field($model, 'had_firearm_accidents') ?>

    <?php // echo $form->field($model, 'firearm_accidents_notes') ?>

    <?php // echo $form->field($model, 'had_previous_illness') ?>

    <?php // echo $form->field($model, 'previous_illness_notes') ?>

    <?php // echo $form->field($model, 'received_treatment') ?>

    <?php // echo $form->field($model, 'treatment_notes') ?>

    <?php // echo $form->field($model, 'notes') ?>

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
