<?php

use app\models\Bank;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/** @var yii\web\View $this */
/** @var app\models\Branch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="branch-form">

    <?php $form = ActiveForm::begin(); ?> </h1><hr>
    <div class="row">
         <div class="col-md-6">
            <div class="form-group">
                <?= Html::Button(Yii::t('app', 'New'), ['class' => 'btn btn-primary', 'id' => 'newButton']) ?>
                <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                <?= Html::a(Yii::t('app', 'Back'), ['/branch',], ['class' => 'btn btn-danger']) ?>
                
            </div> 
        <!-- JavaScript to handle the clear action -->
        <script>
            document.getElementById('newButton').addEventListener('click', function(event) {
                event.preventDefault();
                // Clear form fields
                $('#<?= $form->id ?>')[0].reset();
            });
        </script>
        </div>  
    <br>

    <div class="row">
         <div class="col-md-6">
                    
            <?= $form->field($model, 'bank')->widget(Select2::class, [
            'data' => \yii\helpers\ArrayHelper::map(\app\models\Bank::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
            'options' => ['placeholder' => Yii::t('app','Select an bank ...')],
            'pluginOptions' => [
                'allowClear' => true
            ],
            ]) ?>

            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?php ActiveForm::end(); ?>

</div>
