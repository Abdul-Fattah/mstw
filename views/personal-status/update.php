<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PersonalStatus $model */

// $this->title = Yii::t('app', 'Update Personal Status: {name}', [
//     'name' => $model->id,
// ]);

$this->title = Yii::t('app', 'Update Personal Status') . ' : ' . Yii::t('app', '{name}', ['name' => $model->id]);

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Personal Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="personal-status-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
