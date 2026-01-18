<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DisabilityPercent $model */

$this->title = Yii::t('app', 'Update Disability Percent') . ' : ' . Yii::t('app', '{name}', ['name' => $model->name]);

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Disability Percents'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="disability-percent-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
