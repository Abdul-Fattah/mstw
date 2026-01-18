<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\date\DatePicker;

/** @var yii\web\View $this */
/** @var app\models\DisabilitySearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="disability-search">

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

    <!-- <?= $form->field($model, 'personal') ?> -->

    <?= $form->field($model, 'disability_type')->widget(Select2::class, [
        'data' => \yii\helpers\ArrayHelper::map(\app\models\disabilityType::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
        'options' => ['placeholder' =>  Yii::t('app','أدخل نوع الإصابة')],
        'pluginOptions' => [
            'allowClear' => true
        ],
     ]) ?>

    <!-- <?= $form->field($model, 'disability_descr') ?> -->
        </div>

        <div class="col-md-4">

        <?= $form->field($model, 'disability_data')->widget(DatePicker::class, [
    'options' => ['placeholder' =>  Yii::t('app','أدخل التاريخ')],
    'pluginOptions' => [
        'autoclose' => true,
        'format' => 'yyyy-mm-dd' // Set the desired date format
    ]
    ]);?>

    <?php // echo $form->field($model, 'swear') ?>

    <?php // echo $form->field($model, 'disability_percent') ?>

    <?php // echo $form->field($model, 'category_type') ?>
        </div>
        <div class="col-md-4">

        <?= $form->field($model, 'war')->widget(Select2::class, [
        'data' => \yii\helpers\ArrayHelper::map(\app\models\War::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
        'options' => ['placeholder' => Yii::t('app', 'Select an war ...')],
        'pluginOptions' => [
            'allowClear' => true
        ],
     ]) ?>

    <?php // echo $form->field($model, 'reason_it') ?>

    <?php // echo $form->field($model, 'where_it') ?>

    <?php // echo $form->field($model, 'note') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>
        </div>
</div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
