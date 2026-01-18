<?php

use app\models\Disability;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\DisabilitySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Disabilities');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="disability-index">

    <h1><?= Html::encode($this->title) ?></h1>
    </h1><hr>

    <p>
        <!-- <?= Html::a(Yii::t('app', 'Create Disability'), ['create'], ['class' => 'btn btn-success']) ?> -->
    </p>
    <br>

    <?php Pjax::begin(); ?>
    <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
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
            [
                'attribute' => 'disability_type',
                'label' => Yii::t('app', 'Disability Type Name'),
                'value' => function ($model) {
                    return $model->disabilityType->name;
                },
            ],
            //'disability_descr',
            'disability_data',
            //'swear',
            //'disability_percent',
            //'category_type',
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
            //'where_it',
            //'note',
            //'created_by',
            //'updated_by',
            //'created_at',
            //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Disability $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
