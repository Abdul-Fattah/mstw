<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ResidenceReason $model */

$this->title = Yii::t('app', 'Create residence-reason');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'residence-reason'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chronic-diseases-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
