<?php

use app\models\Bank;
use kartik\depdrop\DepDrop;
use kartik\file\FileInput;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\date\DatePicker;




/** @var yii\web\View $this */
/** @var app\models\Personal $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="personal-form">

    <?php $form = ActiveForm::begin(); ?></h1>
    <hr>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <?= Html::Button(Yii::t('app', 'New'), ['class' => 'btn btn-primary', 'id' => 'newButton']) ?>
                <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                <?= Html::Button(Yii::t('app', 'Back'), ['class' => 'btn btn-danger', 'id' => 'backButton']) ?>
            </div>
            <!-- JavaScript to handle the clear action -->
            <script>
                document.getElementById('newButton').addEventListener('click', function (event) {
                    event.preventDefault();
                    // Clear form fields
                    $('#<?= $form->id ?>')[0].reset();
                });
                document.getElementById('backButton').addEventListener('click', function () {
                    // Redirect to the specified URL
                    window.location.href = 'index.php?r=personal%2Findex';
                });
            </script>
        </div>

        <div class="row">
            <div class="col-md-3">



                <?= $form->field($model, 'personal_id')->textInput() ?>

                <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'date_of_birth')->widget(DatePicker::class, [
                    'options' => ['placeholder' => 'ادخل التاريخ'],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd' // Set the desired date format
                    ]
                ]); ?>
                <?= $form->field($model, 'weight')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'identity')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'family_book_no')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'city')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\City::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an city ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

                <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'job')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Job::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an job ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

                <!-- <?= $form->field($model, 'bank')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Bank::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an bank ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?> -->
                <?= $form->field($model, 'bank')->widget(Select2::classname(), [
                    'data' => ArrayHelper::map(Bank::find()->all(), 'id', 'name'),
                    'options' => ['id' => 'bank-id'],
                    'pluginOptions' => [
                        'placeholder' => 'ادخل مصرف',
                    ],
                ]) ?>
                <?= $form->field($model, 'residence')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\residence::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an residence ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>
                <?= $form->field($model, 'residence_reason')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\ResidenceReason::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an residence_reason ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>




            </div>
            <div class="col-md-3">

                <?= $form->field($model, 'barcode')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'mother_name')->textInput(['maxlength' => true]) ?>

                <!-- <?= $form->field($model, 'gender')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Gender::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an gender ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?> -->

                <?= $form->field($model, 'blood_type')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\BloodType::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an blood_type ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

                <?= $form->field($model, 'height')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'passport')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'family_paper_no')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'locality')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'phone_kin')->textInput(['maxlength' => true]) ?>


                <?= $form->field($model, 'employer')->textInput(['maxlength' => true]) ?>

                <!-- <?= $form->field($model, 'branch')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Branch::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an branch ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?> -->

                <?= $form->field($model, 'branch')->widget(DepDrop::classname(), [
                    'options' => ['id' => 'branch-id'],
                    'pluginOptions' => [
                        'depends' => ['bank-id'], // ID of the parent dropdown
                        'placeholder' => 'ادخل فرع',
                        'url' => Url::to(['/personal/load-child-dropdown']),
                    ],
                ]) ?>

                <?= $form->field($model, 'category_type')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\categoryType::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an category_type ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

                <?= $form->field($model, 'disability_percent')->textInput(['maxlength' => true]) ?>



            </div>
            <div class="col-md-3">

                <?= $form->field($model, 'drawer_no')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'national_id')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'chronic_diseases')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\ChronicDiseases::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an chronic_diseases ...')],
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

                <?= $form->field($model, 'marital_status')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\MaritalStatus::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an marital_status ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

                <?= $form->field($model, 'family_reg_no')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'nearest_point')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'office')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Office::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an office ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>

                <?= $form->field($model, 'work_address')->textInput(['maxlength' => true]) ?>


                <?= $form->field($model, 'account')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'rep_name')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'rep_role')->textInput(['maxlength' => true]) ?>


            </div>
            <div class="col-md-3">

                <?php if (empty($model->image)) {

                    echo $form->field($model, 'file')->widget(FileInput::classname(), ['options' => ['accept' => 'image/*'],]);
                } else {
                    $allimage[] = Html::img($model->image, ['class' => 'file-preview-image']);

                    echo $form->field($model, 'file')->widget(
                        FileInput::classname(),
                        [
                            'options' => ['accept' => 'image/*'],
                            'pluginOptions' => [
                                'initialPreview' => [$allimage],
                                'overwriteInitial' => false
                            ],
                        ]
                    );
                }
                ?>

                <?= $form->field($model, 'status')->widget(Select2::class, [
                    'data' => \yii\helpers\ArrayHelper::map(\app\models\Status::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
                    'options' => ['placeholder' => Yii::t('app', 'Select an status ...')],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>


                <!-- <?= $form->field($model, 'status_date')->textInput(['type' => 'date']) ?> -->
                <?= $form->field($model, 'status_date')->widget(DatePicker::class, [
                    'options' => [
                        // 'class' => 'form-control', // Add Bootstrap form-control class for styling
                        'placeholder' => 'ادخل التاريخ',
                    ],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd', // Set the desired date format
                        //  'todayHighlight' => true, // Highlight today's date
                        //'rtl' => true, // Right-to-left text direction for Arabic
                        'language' => 'ar', // Set the language to Arabic
                        // 'forceParse' => false, // Do not force parsing of the input value as a date
                        'calendarWeeks' => true, // Show week numbers
                        'clearBtn' => true, // Show clear button
                    ],
                ]);
                ?>


                <?= $form->field($model, 'status_notes')->textarea(['rows' => 14]) ?>


            </div>
        </div>
        <?php ActiveForm::end(); ?>

    </div>

    <script>
        // $(document).ready(function () {
        //     $('#bank').on('change', function () {
        //         if ($(this).val()) {
        //             $('#branch-id').prop('disabled', false); // Enable the branch dropdown
        //         } else {
        //             $('#branch-id').prop('disabled', true); // Disable the branch dropdown
        //         }
        //     });
        // });
        // $(document).ready(function () {
        //     $('#bank-id').on('change', function () {
        //         var bankId = $(this).val();
        //         if (bankId) {
        //             $('#branch-id').prop('disabled', false); // Enable the branch dropdown
        //             $('#branch-id').empty(); // Clear branch options
        //             // Trigger the DepDrop functionality to populate branch options
        //             $.ajax({
        //                 url: 'site/branch',
        //                 data: { depdrop_parents: [bankId], _csrf: '<?= Yii::$app->request->getCsrfToken() ?>' },
        //                 type: 'POST',
        //                 success: function (data) {
        //                     if (data.output.length > 0) {
        //                         // Populate branch options
        //                         $.each(data.output, function (key, value) {
        //                             $('#branch-id').append($('<option>').text(value.name).attr('value', value.id));
        //                         });
        //                     } else {
        //                         // No branches found for the selected bank
        //                         $('#branch-id').prop('disabled', true);
        //                     }
        //                 }
        //             });
        //         } else {
        //             $('#branch-id').prop('disabled', true); // Disable the branch dropdown
        //         }
        //     });
        // });



    </script>