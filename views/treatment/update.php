<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Treatment $model */
//$this->title = Yii::t('app', 'Create Treatment'). ' / تاريخ الاصابه ' . $disability->disability_data.' - '. $disability->disabilityType->name;
$this->title = Yii::t('app', 'Update Treatment') .//' / تاريخ الاصابه ' . $disability->disability_data.' - '. $disability->disabilityType->name;
 ' : ' . Yii::t('app', '{name}', ['name' => $model->id]);

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Treatments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="treatment-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'disability' => $disability
    ]) ?>

</div>
