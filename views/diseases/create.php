<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\diseases $model */

$this->title = Yii::t('app', 'Create diseases');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'diseasess'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="diseases-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
