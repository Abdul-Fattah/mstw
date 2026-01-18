<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\AuthItem;
use app\models\base\Department;
use kartik\file\FileInput;
use app\models\Branches;
use kartik\select2\Select2;
/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="user-form">
<?php $form = ActiveForm::begin(); ?>
<div class='row'>
<div class='col-md-6'>

        <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
         
         <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>
         
         <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

         <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

         <?= $form->field($model, 'isActive')->dropDownList([ 'active' => 'active', 'disabled' => 'disabled', ], ['prompt'=>'Select User Status...']) ?>
        
        <?php
        // $form->field($model, 'permission')->widget(Select2::classname(), [
        //             'data' => ArrayHelper::map(AuthItem::find()->where(['!=','type','2'])->asArray()->all(), 'type', 'name'),
        //             'options' => ['placeholder' => Yii::t('app', 'Choose User Type')],
        //             'pluginOptions' => [
        //                 'allowClear' => true
        //             ],
        //             ]); 
        ?>         
        <br>
            <div class="form-group">
           
             <?= Html::a('<i class="fa fa-fw fa-eraser"></i>'.' '."Erase all", Url::toRoute(['create']), ['class' => 'btn btn-danger']) ?>
             <?= Html::submitButton($model->isNewRecord ? '<i class="fa fa-fw fa-save"></i>'.' '.Yii::t('app', 'Create') : '<i class="fa fa-fw fa-edit"></i>'.' '.Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
         
            </div>
</div>
<div class='col-md-3'>
    <?php if (empty($model->img)) {
          
          echo $form->field($model, 'file')->widget(FileInput::classname(),['options' => ['accept' => 'image/*'],]);  
      }else{
          $allimage[] = Html::img("$model->path",  ['class'=>'file-preview-image']);
       
          echo $form->field($model, 'file')->widget(FileInput::classname(),['options' => ['accept' => 'image/*'],
          'pluginOptions' => [
          'initialPreview'=>[$allimage],
          'overwriteInitial'=>false],
          ]
      );    
      
      }
      ?>
    <?php // echo $form->field($model, 'file')->widget(FileInput::classname(),['options' => ['accept' => '*/*','id'=>'files'],]);  ?>
</div> 
</div>
        
    <?php ActiveForm::end(); ?>
</div>
