<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Office $model */

$this->title = Yii::t('app', 'Update Office') . ' : ' . Yii::t('app', '{name}', ['name' => $model->name]);

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Offices'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="office-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
