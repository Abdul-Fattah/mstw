<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ChronicDiseases $model */

$this->title = Yii::t('app', 'Create chronic-diseases');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'residences'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chronic-diseases-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
