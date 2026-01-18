<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Disability $model */

$this->title = Yii::t('app', 'Create Disability');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Disabilities'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="disability-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
