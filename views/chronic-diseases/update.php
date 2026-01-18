<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ChronicDiseases $model */

    $this->title = Yii::t('app', 'Update ChronicDiseases') . ' : ' . Yii::t('app', '{name}', ['name' => $model->name]);

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'ChronicDiseases'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="ChronicDiseases-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
