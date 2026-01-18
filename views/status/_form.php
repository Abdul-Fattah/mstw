<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Status $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="status-form">

    <?php $form = ActiveForm::begin(); ?><hr>
    <div class="row">
         <div class="col-md-6">
            <div class="form-group">
                <?= Html::submitButton(Yii::t('app', 'New'), ['class' => 'btn btn-primary', 'id' => 'newButton']) ?>
                <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                <?= Html::a(Yii::t('app', 'Back'), ['/status',], ['class' => 'btn btn-danger']) ?>
                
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
    <b>

    <div class="row">
         <div class="col-md-6">
            
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        </div></div>

    <?php ActiveForm::end(); ?>

</div>
