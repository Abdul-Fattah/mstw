<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Family $model */

$this->title = Yii::t('app', 'Create Family');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Families'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="family-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
