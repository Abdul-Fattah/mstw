<?php

use app\models\User;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use dosamigos\datepicker\DatePicker;
use yii\grid\ActionColumn;

/* @var $this yii\web\View */
/* @var $searchModel app\models\UserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Users');
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <br><h1><?= $this->title = Yii::t('app', 'Users'); ?></h1><hr>
    <?php Pjax::begin(); ?>  
    <?php  echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <!-- <?= Html::a(Yii::t('app', 'انشاء مستخدم جديد'), ['create'], ['class' => 'btn btn-success']) ?>
        <?php //echo Html::a(Yii::t('app', 'Print User'), ['print'], ['class' => 'btn btn-danger']) ?> -->
    </p>

    
     <div id='div1' class="site-about">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'summary'=>'',
        'rowOptions' => function ($searchModel) {
            if ($searchModel->isActive == 'deActive') {
                return ['class' => 'danger'];
            }
        },

        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
           // 'id',
           'username',
           'phone',
           'email',
           'isActive',
           'permission',        
           [
            'class' => ActionColumn::className(),
            'urlCreator' => function ($action, User $model, $key, $index, $column) {
                return Url::toRoute([$action, 'id' => $model->id]);
             }
        ],
            
        ],     
    ]); 
    ?>
    </div>
   <?php Pjax::end(); ?>
</div>