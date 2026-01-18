<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use kartik\select2\Select2;

/** @var yii\web\View $this */
/** @var app\models\PersonalSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="personal-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

<div class="row">
        <div class="col-md-3">

        <?= $form->field($model, 'personal_id') ?>

        <?php echo $form->field($model, 'barcode') ?>


        <?= $form->field($model, 'date_of_birth')->widget(DatePicker::class, [
                    'options' => ['placeholder' => 'ادخل التاريخ'],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd' // Set the desired date format
                    ]
                ]); ?>

        <?= $form->field($model, 'residence_reason')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\ResidenceReason::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an residence_reason ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>       


        </div>

        <div class="col-md-3">

        <?= $form->field($model, 'name') ?>

        <?php echo $form->field($model, 'national_id') ?>



        <?= $form->field($model, 'city')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\City::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an city ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

        <?= $form->field($model, 'chronic_diseases')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\ChronicDiseases::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an chronic_diseases ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

        </div>
        <div class="col-md-3">
       
        <?= $form->field($model, 'r_fullname') ?>

        <?php  echo $form->field($model, 'passport') ?>

        <?= $form->field($model, 'office')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Office::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an office ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

<?= $form->field($model, 'nationality')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Nationality::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an nationality ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>
                
        </div>
        <div class="col-md-3">
       
       <?= $form->field($model, 'mother_name') ?>

       <?= $form->field($model, 'residence')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\residence::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an residence ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

       <?= $form->field($model, 'job')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Job::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an job ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

<?= $form->field($model, 'status')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Status::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an status ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>    

  
       </div>

       
   

</div>
  

    <!-- <?= $form->field($model, 'personal_id') ?> -->

    


    

  
    <?php // echo $form->field($model, 'locality') ?>

    <?php // echo $form->field($model, 'nearest_point') ?>

    <!-- <?php  echo $form->field($model, 'phone') ?> -->

    <?php // echo $form->field($model, 'phone_kin') ?>

   

    <?php // echo $form->field($model, 'identity') ?>



    <?php // echo $form->field($model, 'family_book_no') ?>

    <?php // echo $form->field($model, 'family_paper_no') ?>

    <?php // echo $form->field($model, 'family_reg_no') ?>

    <?php // echo $form->field($model, 'marital_status') ?>

    <!-- <?php  echo $form->field($model, 'gender') ?> -->

    <!-- <?php  echo $form->field($model, 'nationality') ?> -->

    <?php // echo $form->field($model, 'job') ?>

    <?php // echo $form->field($model, 'employer') ?>

    <?php // echo $form->field($model, 'work_address') ?>

    <?php // echo $form->field($model, 'image') ?>

   
    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'drawer_no') ?>



    <?php // echo $form->field($model, 'bank') ?>

    <?php // echo $form->field($model, 'branch') ?>

    <?php // echo $form->field($model, 'account') ?>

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
