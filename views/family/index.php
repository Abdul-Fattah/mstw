<?php

use app\models\Family;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\FamilySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Families');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="family-index">

    <h1><?= Html::encode($this->title) ?></h1><hr>

    <p>
        <!-- <?= Html::a(Yii::t('app', 'Create Family'), ['create'], ['class' => 'btn btn-success']) ?><b> -->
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
            //'created_by',
            //'updated_by',
            //'created_at',
            //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Family $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
            //    'class' => 'yii\grid\ActionColumn',
            //     'options'=>['style'=>'width:120px;'],
            //     'template'=>'<div class="btn-group btn-group-sm" role="group" aria-label="...">{view}</div>',
            //     'buttons'=>[
            //         'view'=>function($url){
            //             return Html::a('<i class="fa fa-eye"></i>',$url,['class'=>'btn btn-default']);
            //         },
            //         // 'update'=>function($url,$searchModel,$key){
            //         //     return Html::a('<i class="fa fa-edit"></i>',$url,['class'=>'btn btn-default']);
            //         // },
            //     ]
            ]
        ],
   ); ?>

    <?php Pjax::end(); ?>

</div>
