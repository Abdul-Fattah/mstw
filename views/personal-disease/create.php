<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PersonalDisease $model */

$this->title = Yii::t('app', 'Create Personal Disease');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Personal Diseases'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="personal-disease-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
