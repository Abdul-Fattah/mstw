<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\war $model */

$this->title = Yii::t('app', 'Create War');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Wars'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="war-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
