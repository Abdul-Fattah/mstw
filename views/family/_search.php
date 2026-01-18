<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/** @var yii\web\View $this */
/** @var app\models\FamilySearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="family-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <!-- <?= $form->field($model, 'id') ?> -->

    <div class="row">
        <div class="col-md-4">

    <?= $form->field($model, 'personal') ?>
        </div>
        <div class="col-md-4">
    <?= $form->field($model, 'name') ?>
        </div>
        <div class="col-md-4">
        <?= $form->field($model, 'family_type')->widget(Select2::class, [
    'data' => \yii\helpers\ArrayHelper::map(\app\models\FamilyType::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
    'options' => ['placeholder' => Yii::t('app','صلة علاقة')],
    'pluginOptions' => [
        'allowClear' => true
    ],
     ]) ?>
        </div>
        <div class="col-md-4">
        <?= $form->field($model, 'gender')->widget(Select2::class, [
    'data' => \yii\helpers\ArrayHelper::map(\app\models\Gender::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
    'options' => ['placeholder' => Yii::t('app','Select an gender ...')],
    'pluginOptions' => [
        'allowClear' => true
    ],
     ]) ?>
        </div>
        <div class="col-md-4">

    <?php  echo $form->field($model, 'national_id') ?>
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
