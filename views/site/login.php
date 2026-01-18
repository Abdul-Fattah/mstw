<?php

use app\models\CompanyInfo;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

$this->title = 'Sign In';

?>
<?php $path = CompanyInfo::find()->select(['path'])->one(); ?>

<!DOCTYPE html>
<html lang="ar">

<head>
	<title>Login V18</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body style="background-color: #666666;">

	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-form validate-form">
					<span class="login100-form-title p-b-43">

						<img style="width:25%" src="<?= $path["path"] ?>" class="img-circle" />
						<br><br>
						تسجيل الدخول للمتابعة
					</span>
					<?php $form = ActiveForm::begin(['id' => 'login-form', 'enableClientValidation' => false]); ?>
					<div class="wrap-input100 validate-input m-b-16">
						<?= $form
							->field($model, 'username')
							->label(false)
							->textInput(['placeholder' => $model->getAttributeLabel('username'), 'class' => 'input100']) ?>
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<span class="lnr lnr-lock"></span>
						</span>
					</div>

					<div class="wrap-input100 validate-input m-b-16" data-validate="Password is required">
						<?= $form
							->field($model, 'password')
							->label(false)
							->passwordInput(['placeholder' => $model->getAttributeLabel('password'), 'class' => 'input100']) ?>
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<span class="lnr lnr-lock"></span>
						</span>
					</div>
					<br> <br> <br>
					<div class="container-login100-form-btn">
						<?= Html::submitButton(
							Yii::t('app', 'Sign in'),
							[
								'class' => 'login100-form-btn',
								'name' => 'login-button'
							]
						) ?>
					</div>
					<br><br>
					<div class="text-center p-t-46 p-b-20">
						<span class="txt2">
							<a class="txt1 bo1 hov1" href="?r=site%2Fregister">
								<?php //echo Yii::t('app','Sign Up'); ?>
							</a>
						</span>
					</div>
					<br><br>
					<div class="login100-form-social flex-c-m">
						<a href="//www.nsr.ly" target="_blank" class="login100-form-social-item flex-c-m bg1 m-r-5">
							<i class="fa fa-facebook-f" aria-hidden="true"></i>
						</a>
					</div>
					<br><br>
					<?php ActiveForm::end(); ?>
				</div>
				<div class="login100-more" style="background-image: url(<?= $path["path"] ?>);">

				</div>
			</div>
		</div>
</body>

<?php $this->registerCssFile("@web/fonts/font-awesome-4.7.0/css/font-awesome.min.css"); ?>

</html>