<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PersonalStatus $model */

$this->title = Yii::t('app', 'Create Personal Status');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Personal Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="personal-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
