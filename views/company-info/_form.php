<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;
/* @var $this yii\web\View */
/* @var $model app\models\CompanyInfo */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="company-info-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data'], 'id' => 'company-info-form']); ?>

    <div class="row">

        <div class="col-md-4">

            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'work')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'address')->textarea(['rows' => 9]) ?>
        </div>

        <div class='col-md-4'>

            <?= $form->field($model, 'phone1')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'phone2')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'phone3')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'fax')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

        </div>

        <div class='col-md-3'>
            <?php if (empty($model->path)) {

                echo $form->field($model, 'file')->widget(FileInput::classname(), ['options' => ['accept' => 'image/*'],]);
            } else {
                $allimage[] = Html::img($model->path,  ['class' => 'file-preview-image']);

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
        </div>

    </div>
    <br>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? '<i class="fa fa-fw fa-save"></i>' . '' . Yii::t('app', 'Save') : '<i class="fa fa-fw fa-save"></i>' . '' . Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success btn-lg' : 'btn btn-success btn-lg']) ?>
        <?= Html::a('<i class="fa fa-fw fa-window-close"></i>' . ' ' . Yii::t('app', 'Cancel'), ['/company-info/index'], ['class' => 'btn btn-primary btn-lg']) ?>
    </div>
    <?php ActiveForm::end(); ?>

</div>