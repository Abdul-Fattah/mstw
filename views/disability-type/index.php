<?php

use app\models\DisabilityType;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\DisabilityTypeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
 
 
$this->title = Yii::t('app', 'Disability Types');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="disability-type-index">

    <h1><?= Html::encode($this->title) ?></h1><hr>

    <p>
        <?= Html::a(Yii::t('app', 'Create Disability Type'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <br>

    <?php Pjax::begin(); ?>
    <?php  //echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id',
            'name',
            // 'created_by',
            // 'updated_by',
            // 'created_at',
            // //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, DisabilityType $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
