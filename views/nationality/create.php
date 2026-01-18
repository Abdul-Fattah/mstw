<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Nationality $model */

$this->title = Yii::t('app', 'Create Nationality');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Nationalities'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="nationality-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
