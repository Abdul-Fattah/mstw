<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\MaritalStatus $model */

$this->title = Yii::t('app', 'Create Marital Status');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Marital Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="marital-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
