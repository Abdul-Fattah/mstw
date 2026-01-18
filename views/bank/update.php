<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Bank $model */

$this->title = Yii::t('app', 'Update Bank') . ' : ' . Yii::t('app', '{name}', ['name' => $model->name]);

// $this->title = Yii::t('app', 'Update Bank: {name}', [
//     'name' => $model->name,
// ]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Banks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="bank-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
