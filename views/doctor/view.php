<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Doctor $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Doctors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="doctor-view">

    <h1><?= Html::encode($this->title) ?></h1>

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

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'personal',
            'disability',
            'final_diagnosis:ntext',
            'reviewed',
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
