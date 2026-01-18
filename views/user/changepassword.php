<?php 
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = Yii::t('app', 'Change Password') ;
// $this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-changepassword">
<br><h1 class="page-header"><?= Html::encode($this->title) ?></h1><hr>
    <p><h3>الرجاء تعبئة كافة الحقول لتغيير كلمة المرور</h3></p>
    <hr>
    <?php $form = ActiveForm::begin([
        // 'id'=>'changepassword-form',
        // 'options'=>['class'=>'form-horizontal'],
        // 'fieldConfig'=>[
        //     'template'=>"{label}\n<div class=\"col-lg-6\">
        //                 {input}</div>\n<div class=\"col-lg-7\">
        //                 {error}</div>",
        //     'labelOptions'=>['class'=>'col-lg-4 control-label'],
        // ],
    ]); ?>
    <br>
    <?= $form->field($model, 'oldpass')->passwordInput(['maxlength' => true]) ?>

     <br>
     <?= $form->field($model, 'newpass')->passwordInput(['maxlength' => true]) ?>
     <br>
     <?= $form->field($model, 'repeatnewpass')->passwordInput(['maxlength' => true]) ?>    

        <div class="form-group">
        <!-- class="col-lg-offset-2 col-lg-11" -->
            <div class="col-lg-offset-2 col-lg-11">
                <?= Html::submitButton(Yii::t('app', 'Save') ,[
                    'class'=>'btn btn-success'
                ]) ?>
                
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>