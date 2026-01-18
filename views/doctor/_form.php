<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Doctor $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="doctor-form">

    <?php $form = ActiveForm::begin(); ?><hr>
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

    <?= $form->field($model, 'final_diagnosis')->textarea(['rows' => 10]) ?>

    <div class="row">
        <div class="col-md-6">

    <?= $form->field($model, 'reviewed')->dropDownList(['قم بأختيار', '1' => 'نعم', '2' => 'لا'])->label(yii::t('app', 'Reviewed')) ?>
        </div></div>

    <?php ActiveForm::end(); ?>

</div>
