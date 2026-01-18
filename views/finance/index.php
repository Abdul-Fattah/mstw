<?php

use app\models\Finance;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\FinanceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Finances');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="finance-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <hr>

    <p>
        
    </p>
    <br>

    <?php Pjax::begin(); ?>
    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id',
            // 'personal',
          //  'expenses',
          [
            'attribute' => 'expenses',
            'label' => Yii::t('app', 'Expenses'),
            'value' => function ($model) {
               // Check if the relation is not null before accessing the "name" property
               if ($model->expenses0 !== null) {
                return $model->expenses0->name;
                    } else {
                        return '<span style="color: red;">(لم يحدد)</span>';
                    }
                },
                'format' => 'raw', // Ensure that HTML formatting is rendered
    
        ],
            'finance_date',
            'finance_value',
            //'note:ntext',

            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Finance $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
