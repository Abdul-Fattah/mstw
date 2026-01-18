<?php

use app\models\Doctor;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\DoctorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Doctors');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="doctor-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <hr>

    <p>
        <!-- <?= Html::a(Yii::t('app', 'Create Doctor'), ['create'], ['class' => 'btn btn-success']) ?> -->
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
                if ($model->personal0 !== null) {
                    return $model->personal0->name;
                } else {
                    return 'N/A'; // Or any other default value or message
                }
            },
        ],
        
        [
            'attribute' => 'disability0.disabilityType.name',
            'label' => Yii::t('app', 'Disability Type'),
            'value' => function ($model) {
                if ($model->disability0 !== null) {
                    return $model->disability0->disabilityType->name;
                } else {
                    return 'N/A'; // Or any other default value or message
                }
            },
        ],
    
            'final_diagnosis:ntext',
            [
                'attribute' => 'reviewed',
                'label' => Yii::t('app', 'Reviewed'),
                'value' => function ($model) {
                    return $model->reviewed == 1 ? 'نعم' : 'لا';
                },
                'format' => 'raw', // Use 'raw' format to interpret the value as HTML
            ],
            //'created_by',
            //'updated_by',
            //'created_at',
            //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Doctor $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
