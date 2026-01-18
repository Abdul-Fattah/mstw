<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Disability $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Disabilities'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="disability-view">

    <h1><?= Html::encode($this->title) ?></h1></h1><hr> 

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
                    [
                        'attribute' => 'disabilityType.name', 
                        'label' => Yii::t('app', 'Disability Type'), // Set a custom label
                    ],
                    'disability_data',
                    // [
                    //     'attribute' => 'disabilityPercent.name', 
                    //     'label' => Yii::t('app', 'Disability Percent'), // Set a custom label
                    // ],
                    'reason_it',
                    [
                        'attribute' => 'swear0.name', 
                        'label' => Yii::t('app', 'Swear'), // Set a custom label
                    ],
                    [
                        'attribute' => 'createdBy.username', // Assuming 'username' is the user's name field in the User model
                        'label' => Yii::t('app', 'Created By'), // Set a custom label
                    ],
                    'created_at',
                ],
            ]) ?>
    </div>
        <div class="col-sm-6 col-md-6 col-lg-6">
            <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        [
                            'attribute' => 'personal0.name', 
                            'label' => Yii::t('app', 'Personal'), // Set a custom label
                        ],
                        'disability_descr',
                        [
                            'attribute' => 'war0.name', 
                            'label' => Yii::t('app', 'War'), // Set a custom label
                        ],
                        // [
                        //     'attribute' => 'categoryType.name', 
                        //     'label' => Yii::t('app', 'Category Type'), // Set a custom label
                        // ],
                        'where_it',
                        'note',
                        [
                            'attribute' => 'updatedBy.username', // Assuming 'username' is the user's name field
                            'label' => Yii::t('app', 'Updated By'), // Set a custom label
                        ],
                        'updated_at',
                    ],
            ]) ?>    
        </div>

</div>
