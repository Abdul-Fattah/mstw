<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Family $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Families'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="family-view">

    <h1><?= Html::encode($this->title) ?></h1><hr>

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
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'personal0.name', // Assuming 'username' is the user's name field in the User model
                'label' => Yii::t('app', 'Personal'), // Set a custom label
            ],
            'name',
            [
                'attribute' => 'familyType.name', // Assuming 'username' is the user's name field in the User model
                'label' => Yii::t('app', 'Family Type'), // Set a custom label
            ],
            'national_id',
            [
                'attribute' => 'gender0.name', // Assuming 'username' is the user's name field in the User model
                'label' => Yii::t('app', 'Gender'), // Set a custom label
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
