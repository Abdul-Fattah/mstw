<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Treatment $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Treatments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="treatment-view">

    <h1><?= Html::encode($this->title) ?></h1><hr>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>
    <br>
    <div class="row">
        <div class="col-sm-6 col-md-6 col-lg-6">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'disability',
            [
                'attribute' => 'has_complications',
                'label' => Yii::t('app', 'Has Complications'),
                'value' => function ($model) {
                    return $model->has_complications == 1 ? 'نعم' : 'لا';
                },
                'format' => 'raw', // Use 'raw' format to interpret the value as HTML
            ],
            'complications_notes:ntext',
            [
                'attribute' => 'has_attending_doctor',
                'label' => Yii::t('app', 'Has Attending Doctor'),
                'value' => function ($model) {
                    return $model->has_attending_doctor == 1 ? 'نعم' : 'لا';
                },
                'format' => 'raw', // Use 'raw' format to interpret the value as HTML
            ],
            'doctor_phone',
            [
                'attribute' => 'takes_medications',
                'label' => Yii::t('app', 'Takes Medications'),
                'value' => function ($model) {
                    return $model->takes_medications == 1 ? 'نعم' : 'لا';
                },
                'format' => 'raw', // Use 'raw' format to interpret the value as HTML
            ],
            'medications_notes:ntext',
            [
                'attribute' => 'had_firearm_accidents',
                'label' => Yii::t('app', 'Had Firearm Accidents'),
                'value' => function ($model) {
                    return $model->had_firearm_accidents == 1 ? 'نعم' : 'لا';
                },
                'format' => 'raw', // Use 'raw' format to interpret the value as HTML
            ],
            'firearm_accidents_notes:ntext',
            'received_treatment',
            'treatment_notes:ntext',
        ],
    ]) ?>
    </div>
    <div class="col-sm-6 col-md-6 col-lg-6">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'personal',
            'disability',
            'had_surgery_last_six_months',
            'surgery_notes:ntext',
            'doctor_name',
            'doctor_address',
            'has_chronic_conditions',
            'chronic_conditions_notes:ntext',
            'had_previous_illness',
            'previous_illness_notes:ntext',
            'notes:ntext',

        ],
    ]) ?>
    </div>


        <div class="col-sm-6 col-md-6 col-lg-6">

        <?= DetailView::widget([
            'model' => $model,
            'attributes' =>[ 
                'created_by',
                'updated_by',
            
            ],
        ]) ?>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-6">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'created_at',
                'updated_at',

            ],
        ]) ?>
        </div>

            </div>
</div>
