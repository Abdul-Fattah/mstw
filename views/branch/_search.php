<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/** @var yii\web\View $this */
/** @var app\models\BranchSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="branch-search">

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

            <?= $form->field($model, 'bank')->widget(Select2::class, [
            'data' => \yii\helpers\ArrayHelper::map(\app\models\Bank::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
            'options' => ['placeholder' => Yii::t('app','Select an bank ...')],
            'pluginOptions' => [
                'allowClear' => true
            ],
            ]) ?>
        </div>

        <div class="col-md-4">

            <?= $form->field($model, 'name') ?>

            <!-- <?= $form->field($model, 'created_by') ?> -->

            <!-- <?= $form->field($model, 'updated_by') ?> -->

            <?php // echo $form->field($model, 'created_at') 
            ?>

            <?php // echo $form->field($model, 'updated_at') 
            ?>

        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>