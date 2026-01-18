<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\date\DatePicker;
use kartik\datecontrol\DateControl;

/** @var yii\web\View $this */
/** @var app\models\Disability $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="disability-form">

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
                   // window.location.href = 'index.php?r=bank';
                });
            </script>
    </div>

    <div class="row">
    <div class="col-md-6">

    <!-- <?= $form->field($model, 'personal')->widget(Select2::class, [
        'data' => \yii\helpers\ArrayHelper::map(\app\models\personal::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
        'options' => ['placeholder' => 'Select an option ...'],
        'pluginOptions' => [
            'allowClear' => true
        ],

     ]) ?> -->

    <?= $form->field($model, 'disability_type')->widget(Select2::class, [
        'data' => \yii\helpers\ArrayHelper::map(\app\models\disabilityType::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
        'options' => ['placeholder' =>  Yii::t('app','Select disability type')],
        'pluginOptions' => [
            'allowClear' => true
        ],
     ]) ?>

    <?= $form->field($model, 'disability_data')->widget(DatePicker::class, [
    'options' => ['placeholder' =>  Yii::t('app','Enter disability_data ...')],
    'pluginOptions' => [
        'autoclose' => true,
        'format' => 'yyyy-mm-dd' // Set the desired date format
    ]
    ]);?>

<!-- <?= $form->field($model, 'disability_percent')->textInput(['maxlength' => true]) ?> -->


    <?= $form->field($model, 'reason_it')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'swear')->widget(Select2::class, [
        'data' => \yii\helpers\ArrayHelper::map(\app\models\Swear::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
        'options' => ['placeholder' =>  Yii::t('app','Select an swear ...')],
        'pluginOptions' => [
            'allowClear' => true
        ],
     ]) ?>

    </div>
    <div class="col-md-6">

    <?= $form->field($model, 'disability_descr')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'war')->widget(Select2::class, [
        'data' => \yii\helpers\ArrayHelper::map(\app\models\War::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
        'options' => ['placeholder' => Yii::t('app', 'Select an war ...')],
        'pluginOptions' => [
            'allowClear' => true
        ],
     ]) ?>

    <!-- <?= $form->field($model, 'category_type')->widget(Select2::class, [
        'data' => \yii\helpers\ArrayHelper::map(\app\models\categoryType::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
        'options' => ['placeholder' =>  Yii::t('app','Select an category_type ...')],
        'pluginOptions' => [
            'allowClear' => true
        ],
     ]) ?> -->
 
    <?= $form->field($model, 'where_it')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'note')->textInput(['maxlength' => true]) ?>

    </div>

    <?php ActiveForm::end(); ?>

</div>
