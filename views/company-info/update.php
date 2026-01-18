<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CompanyInfo $model */

// $this->title = Yii::t('app', 'Update Company Info: {name}', [
//     'name' => $model->name,
// ]);
$this->title = Yii::t('app', 'Update Company Info') . ' : ' . Yii::t('app', '{name}', ['name' => $model->name]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Company Infos'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="company-info-update">

    <h1><?= Html::encode($this->title) ?></h1><hr>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
