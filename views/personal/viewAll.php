<?php

use app\models\Disability;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Personal $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Personals'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="personal-view">

<h1><?= Html::encode($this->title) ?></h1>

<hr>

<p>
<div class="row">
    <div class="col-md-9">
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <!-- <?= Html::a(Yii::t('app', 'Create Disability'), ['/disability/create', 'personal' => $model->id], ['class' => 'btn btn-warning']) ?> -->
        <!-- <?= Html::a(Yii::t('app', 'Create Family'), ['/family/create', 'personal' => $model->id], ['class' => 'btn btn-success']) ?> -->
        <!-- <?= Html::a(Yii::t('app', 'Finance'), ['/finance/create', 'personal' => $model->id], ['class' => 'btn btn-info']) ?> -->
        <!-- <?= Html::a(Yii::t('app', 'Uploaded File'), ['/image/create', 'personal' => $model->id], ['class' => 'btn btn-secondary']) ?> -->

    </div>
 
    <div class="col-md-3">
        <div class="row">
            <div class="col-md-9">
            </div>
            <div class="col-md-3">
                <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
    </div>
    </p>
    <br>
    <div class="row">
        <div class="col-sm-6 col-md-6 col-lg-6">

            <?= DetailView::widget([
                'model' => $model,

                'attributes' => [

                    'id',
                    'barcode',
                    'name',
                    'national_id',
                    [
                        'attribute' => 'gender0.name',
                        'label' => Yii::t('app', 'Gender'),
                    ],
                    'identity',
                    [
                        'attribute' => 'maritalStatus.name',
                        'label' => Yii::t('app', 'Marital Status'),
                    ],
                    'family_paper_no',
                    [
                        'attribute' => 'city0.name',
                        'label' => Yii::t('app', 'City'),
                    ],
                    'nearest_point',
                    'phone_kin',
                    [
                        'attribute' => 'job0.name',
                        'label' => Yii::t('app', 'Job'),
                    ],
                    'work_address',
                    [
                        'attribute' => 'branch0.name',
                        'label' => Yii::t('app', 'Branch'),
                    ],


                    [
                        'attribute' => 'status0.name',
                        'label' => Yii::t('app', 'Status'),
                    ],

                    [
                        'attribute' => 'createdBy.username', // Assuming 'username' is the user's name field in the User model
                        'label' => Yii::t('app', 'Created By'), // Set a custom label
                    ],
                    [
                        'attribute' => 'updatedBy.username', // Assuming 'username' is the user's name field
                        'label' => Yii::t('app', 'Updated By'), // Set a custom label
                    ],
                    'created_at',
                    'updated_at',
                ],
            ]) ?>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-6">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [

                    'personal_id',
                    'drawer_no',
                    'mother_name',
                    'date_of_birth',
                    [
                        'attribute' => 'nationality0.name',
                        'label' => Yii::t('app', 'Nationality'),
                    ],
                    'passport',
                    'family_book_no',
                    'family_reg_no',
                    'locality',
                    'phone',
                    [
                        'attribute' => 'office0.name',
                        'label' => Yii::t('app', 'Office'),
                    ],
                    'employer',
                    [
                        'attribute' => 'bank0.name',
                        'label' => Yii::t('app', 'Bank'),
                    ],
                    'account',

                    'image',

                    [
                        'attribute' => 'createdBy.username', // Assuming 'username' is the user's name field in the User model
                        'label' => Yii::t('app', 'Created By'), // Set a custom label
                    ],
                    [
                        'attribute' => 'updatedBy.username', // Assuming 'username' is the user's name field
                        'label' => Yii::t('app', 'Updated By'), // Set a custom label
                    ],
                    'created_at',
                    'updated_at',
                ],
            ]) ?>
        </div>
        <hr>
        <!-- <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'summary' => '',
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'id',
                [
                    'attribute' => 'personal',
                    'label' => Yii::t('app', 'Personal Name'),
                    'value' => function ($model) {
                        return $model->personal0->name;
                    },
                ],
                [
                    'attribute' => 'disability_type',
                    'label' => Yii::t('app', 'Disability Type Name'),
                    'value' => function ($model) {
                        return $model->disabilityType->name;
                    },
                ],
                'disability_data',
                [
                    'attribute' => 'war',
                    'label' => Yii::t('app', 'War Name'),
                    'value' => function ($model) {
                        // Check if the relation is not null before accessing the "name" property
                        if ($model->war0 !== null) {
                            return $model->war0->name;
                        } else {
                            return '<span style="color: red;">(لم يحدد)</span>';
                        }
                    },
                    'format' => 'raw', // Ensure that HTML formatting is rendered

                ],
                //'reason_it',
                [

                    'attribute' => Yii::t('app', 'Treatment'),
                    'format' => 'raw',
                    'value' => function ($model, $key, $index, $column) {
                        return Html::a(
                            '',
                            Url::to(['treatment/create', 'personal' => $model->personal, 'disability' => $model->id]),
                            [
                                'id' => 'modalButton',
                                'data-pjax' => true,
                                'action' => Url::to(['treatment/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                'class' => 'button btn btn-primary',
                            ]
                        );
                    }

                ],
                [
                    'attribute' => Yii::t('app', 'Doctor'),
                    'format' => 'raw',
                    'value' => function ($model, $key, $index, $column) {
                        return Html::a(
                            '',
                            Url::to(['doctor/create', 'personal' => $model->personal, 'disability' => $model->id]),
                            [
                                'id' => 'modalButton',
                                'data-pjax' => true,
                                'action' => Url::to(['doctor/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                'class' => 'button btn btn-success',
                            ]
                        );
                    }
                ],
            ],
        ]); ?> -->
        <!-- <hr> -->
        <!-- + -->
        <!-- <?= GridView::widget([
            'dataProvider' => $treatmentDataProvider,
            'filterModel' => $treatmentSearchModel,
            'summary' => '',
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                // 'id',
                [
                    'attribute' => 'personal',
                    'label' => Yii::t('app', 'Personal Name'),
                    'value' => function ($model) {
                        // Check if the relation is not null before accessing the "name" property
                        if ($model->personal0 !== null) {
                            return $model->personal0->name;
                        } else {
                            return '<span style="color: red;">(لم يحدد)</span>';
                        }
                    },
                    'format' => 'raw', // Ensure that HTML formatting is rendered
                ],
                [
                    'attribute' => 'disability0.disability_data',
                    'label' => Yii::t('app', 'Disability Date'),
                    'value' => function ($model) {
                        if ($model->disability0 !== null) {
                            return $model->disability0->disability_data;
                        } else {
                            return '<span style="color: red;">(لم يحدد)</span>';
                        }
                    },
                    'format' => 'raw', // Ensure that HTML formatting is rendered
                ],


            ],
        ]); ?>
        <hr> -->
        <!-- <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'summary' => '',
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'id',
                // 'personal',
                // 'disability',
                'final_diagnosis:ntext',
                'reviewed',

            ],
        ]); ?> -->
        <!-- <?=   // تجربة لبروفايل
                DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'title',                                           // title attribute (in plain text)
                        'description:html',                                // description attribute formatted as HTML
                        [                                                  // the owner name of the model
                            'label' => 'Owner',
                            'value' => $model->owner->name,
                            'contentOptions' => ['class' => 'bg-red'],     // HTML attributes to customize value tag
                            'captionOptions' => ['tooltip' => 'Tooltip'],  // HTML attributes to customize label tag
                        ],
                        'created_at:datetime',                             // creation date formatted as datetime
                    ],
                ]);
                ?> -->


        <!-- <hr> -->
        <!-- Family -->
        <!-- <?= GridView::widget(
            [
                'dataProvider' => $familyDataProvider,
                'filterModel' => $familySearchModel,
                'summary' => '',
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 'id',
                    [
                        'attribute' => 'personal',
                        'label' => Yii::t('app', 'Personal Name'),
                        'value' => function ($model) {
                            return $model->personal0->name;
                        },
                    ],
                    'name',
                    [
                        'attribute' => 'family_type',
                        'label' => Yii::t('app', 'Family Type'),
                        'value' => function ($model) {
                            return $model->familyType->name;
                        },
                    ],
                    [
                        'attribute' => 'gender',
                        'label' => Yii::t('app', 'Gender'),
                        'value' => function ($model) {
                            return $model->gender0->name;
                        },
                    ],
                    //'national_id',

                ]
            ],
        ); ?> -->
        <!-- im -->
    </div>