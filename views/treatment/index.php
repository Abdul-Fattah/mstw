<?php

use app\models\Treatment;
use app\models\Disability;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\TreatmentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Treatments');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="treatment-index">

    <h1><?= Html::encode($this->title) ?></h1><hr>

    <p>
        <!-- <?= Html::a(Yii::t('app', 'Create Treatment'), ['create'], ['class' => 'btn btn-success']) ?> -->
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
        

            //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Treatment $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
