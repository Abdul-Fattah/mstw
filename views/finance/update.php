<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Finance $model */


$this->title = Yii::t('app', 'Update Finance') . ' : ' . Yii::t('app', '{name}', ['name' => $model->id]);

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Finances'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="finance-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
