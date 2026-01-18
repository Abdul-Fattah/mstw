<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Treatment $model */

$this->title = Yii::t('app', 'Create Treatment'). ' / تاريخ الاصابه ' . $disability->disability_data.' - '. $disability->disabilityType->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Treatments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="treatment-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'disability' => $disability
    ]) ?>

</div>
