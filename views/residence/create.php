<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\residence $model */

$this->title = Yii::t('app', 'Create residence');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'residences'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="residence-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
