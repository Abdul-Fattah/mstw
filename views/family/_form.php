<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/** @var yii\web\View $this */
/** @var app\models\Family $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="family-form">

    <?php $form = ActiveForm::begin(); ?></h1><hr>
    <div class="row">
    <div class="col-md-3">
    <div class="form-group">
        <!-- <?= Html::Button(Yii::t('app', 'New'), ['class' => 'btn btn-primary', 'id' => 'newButton']) ?> -->
        <?= Html::Button(Yii::t('app', 'New'), ['class' => 'btn btn-primary', 'id' => 'newButton']) ?>
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
        <?= Html::a(Yii::t('app', 'Back'), ['/personal/view','id' => $personalId = Yii::$app->request->get('personal')], ['class' => 'btn btn-danger']) ?>
  </div> 
        <!-- <?= Html::a(Yii::t('app', 'Back'), ['/personal/view','id' => $personalId = Yii::$app->request->get('personal')], ['class' => 'btn btn-danger']) ?> -->
  </div> 
        <!-- JavaScript to handle the clear action -->
        <script>
                document.getElementById('newButton').addEventListener('click', function(event) {
                    event.preventDefault();
                    // Clear form fields
                    $('#<?= $form->id ?>')[0].reset();
                });
                document.getElementById('backButton').addEventListener('click', function() {
                    // Redirect to the specified URL
                    //window.location.href = 'index.php?r=personal%2Findex';
                });
            </script>
    </div>

    <div class="row">
    <div class="col-md-6">


    <!-- <?= $form->field($model, 'personal')->widget(Select2::class, [
    'data' => \yii\helpers\ArrayHelper::map(\app\models\Personal::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
    'options' => ['placeholder' => Yii::t('app','Select an personal ...')],
    'pluginOptions' => [
        'allowClear' => true
    ],
     ]) ?> -->

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'national_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'family_type')->widget(Select2::class, [
    'data' => \yii\helpers\ArrayHelper::map(\app\models\FamilyType::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
    'options' => ['placeholder' => Yii::t('app','صلة علاقة')],
    'pluginOptions' => [
        'allowClear' => true
    ],
     ]) ?>

    <!-- <?= $form->field($model, 'gender')->widget(Select2::class, [
    'data' => \yii\helpers\ArrayHelper::map(\app\models\Gender::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
    'options' => ['placeholder' => Yii::t('app','Select an gender ...')],
    'pluginOptions' => [
        'allowClear' => true
    ],
     ]) ?> -->

    <!-- <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'updated_by')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?> -->

    </div>

    <?php ActiveForm::end(); ?>

</div>
