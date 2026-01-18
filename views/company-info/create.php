<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CompanyInfo $model */

$this->title = Yii::t('app', 'Create Company Info');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Company Infos'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="company-info-create">

    <h1><?= Html::encode($this->title) ?></h1><hr>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
