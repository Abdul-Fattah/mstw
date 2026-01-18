<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use app\models\Disability;

/** @var yii\web\View $this */
/** @var app\models\Treatment $model */
/** @var yii\widgets\ActiveForm $form */
?>


<div class="treatment-form">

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
    <br>
    <div class="row">

                <?php
            
            if ($disability) {
                // Step 3: Populate the $model field with the retrieved data
                $model->disability_date = $disability->disability_data;
            }

            echo $form->field($model, 'disability_date')->textInput()->label(Yii::t('app', 'Disability Date'));
            ?>



        <div class="col-md-6">

            <!-- <?= $form->field($model, 'disability')->widget(Select2::classname(), [
                'data' => \yii\helpers\ArrayHelper::map(Disability::find()->where(['personal' => $personalId = Yii::$app->request->get('personal')])
                    ->orderBy('id')->with('disabilityType')->asArray()->all(), 'disabilityType.id', 'disabilityType.name'),
                'language' => 'ar',
                'options' => ['placeholder' => 'الرجاء اختيار الاصابة ...'],
                'pluginOptions' => [
                    'allowClear' => true,
                    'multiple' => false,
                ],
                'pluginEvents' => [
                    'select2:select' => 'function(event) { '
                        . 'var disability = event.currentTarget.value;'
                        . 'const searchParams = new URLSearchParams(window.location.search);'
                        . ' for (const value of searchParams.values()) {
                            personal =value;}'
                        . '$.get("index.php?r=treatment/get-disability-dates" ,{personalId: personal, disabilityId: disability}, function(data){'
                        . 'var data=$.parseJSON(data);'
                        . 'if(data != null){'
                        . '$("#disability-date").val(data.disability_data);'
                           // Set the "disability_id" hidden input field with the selected disability's ID
                        // .   '$("#disability").yiiActiveForm("validateAttribute", "data-disability_id");'
                        // . '$("#disability-disability_id").val(disability);' // Set the "disability_id" field'
              
                        . '}});}',
                ],
            ]); ?> -->

<!-- <?= $form->field($model, 'disability')->textInput(['maxlength' => true]) ?> -->


            <?= $form->field($model, 'has_complications')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Has Complications')) ?>

            <?= $form->field($model, 'complications_notes')->textarea(['rows' => 6]) ?>

            <?= $form->field($model, 'has_attending_doctor')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Has Attending Doctor')) ?>

            <?= $form->field($model, 'doctor_name')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'takes_medications')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Takes Medications')) ?>

            <?= $form->field($model, 'medications_notes')->textarea(['rows' => 6]) ?>

            <?= $form->field($model, 'had_firearm_accidents')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Had Firearm Accidents')) ?>

            <?= $form->field($model, 'firearm_accidents_notes')->textarea(['rows' => 6]) ?>

            <?= $form->field($model, 'received_treatment')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Received Treatment')) ?>

            <?= $form->field($model, 'treatment_notes')->textarea(['rows' => 6]) ?>

        </div>
        <div class="col-md-6">

            <?= $form->field($model, 'had_surgery_last_six_months')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Had Surgery Last Six Months')) ?>

            <?= $form->field($model, 'surgery_notes')->textarea(['rows' => 6]) ?>

            <?= $form->field($model, 'doctor_address')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'doctor_phone')->textInput(['maxlength' => true]) ?>

            <!-- <?= $form->field($model, 'attending_doctor_notes')->textarea(['rows' => 11]) ?> -->

            <?= $form->field($model, 'has_chronic_conditions')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Has Chronic Conditions')) ?>

            <?= $form->field($model, 'chronic_conditions_notes')->textarea(['rows' => 6]) ?>

            <?= $form->field($model, 'had_previous_illness')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Had Previous Illness')) ?>

            <?= $form->field($model, 'previous_illness_notes')->textarea(['rows' => 6]) ?>

            <?= $form->field($model, 'notes')->textarea(['rows' => 9]) ?>

        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
