<?php

use app\models\PersonalStatus;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\PersonalStatusSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Personal Statuses');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="personal-status-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <hr>

<p>
    
</p>
<br>

    <p>
        <?= Html::a(Yii::t('app', 'Create Personal Status'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

         //   'id',
           // 'personal',
            'status',
            [
                'attribute' => 'expenses',
                'label' => Yii::t('app', 'Expenses'),
                'value' => function ($model) {
                   // Check if the relation is not null before accessing the "name" property
                   if ($model->status0 !== null) {
                    return $model->status0->name;
                        } else {
                            return '<span style="color: red;">(لم يحدد)</span>';
                        }
                    },
                    'format' => 'raw', // Ensure that HTML formatting is rendered
        
            ],
            'status_date',
            'note:ntext',
            //'created_by',
            //'updated_by',
            //'created_at',
            //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PersonalStatus $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
