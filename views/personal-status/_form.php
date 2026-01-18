<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\date\DatePicker;

/** @var yii\web\View $this */
/** @var app\models\PersonalStatus $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="personal-status-form">

    <?php $form = ActiveForm::begin(); ?>

    <hr> 
      <div class="row"> 
        <div class="col-md-6"> 
           <div class="form-group"> 
               <?= Html::Button(Yii::t('app', 'New'), ['class' => 'btn btn-primary', 'id' => 'newButton']) ?> 
               <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?> 
               <?= Html::a(Yii::t('app', 'Back'), ['/personal/view','id' => $personalId = Yii::$app->request->get('personal')], ['class' => 'btn btn-danger']) ?>
                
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
   </div> 
   <!-- <br> --> 
   <div class="row">
    <div class="col-md-6">
   <?= $form->field($model, 'status')->widget(Select2::class, [
   'data' => \yii\helpers\ArrayHelper::map(\app\models\status::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
   'options' => ['placeholder' => Yii::t('app','إضافة حالة')],
   'pluginOptions' => [
       'allowClear' => true
   ],
    ]) ?>

    <?= $form->field($model, 'status_date')->widget(DatePicker::class, [
    'options' => ['placeholder' =>  Yii::t('app','ادخل التاريخ')],
    'pluginOptions' => [
        'autoclose' => true,
        'format' => 'yyyy-mm-dd' // Set the desired date format
    ]
    ]);?>

   

    <?= $form->field($model, 'note')->textarea(['rows' => 6]) ?>

    </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>
