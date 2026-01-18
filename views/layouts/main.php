<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

define('NSR', 'https://nsr.ly/');

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<!--  -->


<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" dir=rtl class="h-100">

<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <header id="header">
        <?php if (Yii::$app->controller->action->id === 'login') {
            echo $this->render('main-login', ['content' => $content]);
        }
        ?>

        <?php

        NavBar::begin([
            //'brandLabel' => 'NavBar Test',
            'brandLabel' => Html::img('@web/images/logo.jpg', ['alt' => Yii::$app->name, 'class' => "nav-brand"]) . ' ' . Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-primary fixed-top'],
            // 'options' => ['class' => 'navbar-expand-md navbar-primary  bg-primary  fixed-top '], // Change 'bg-dark' to 'bg-primary'
            // 'options' => ['class' => 'navbar-expand-md navbar-warning custom-navbar fixed-top'], // Change 'bg-dark' to 'custom-navbar'
            //'class' => ['my-navbar navbar-fixed-top'],
        
        ]);
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav'],
            'encodeLabels' => false,
            'items' => [
                //['label' => Yii::t('app', 'Personal Create'), 'url' => ['/personal/create']],
                [
                    'label' => 'البيانات الشخصية',
                    'url' => ['#'],
                    'items' => [
                        ['label' => Yii::t('app', 'البيانات الشخصية للمبتورين'), 'url' => ['/personal/create']],
                        ['label' => Yii::t('app', 'البيانات الشخصية للاسري'), 'url' => ['/personal/create-prisoner']],
                    ]
                ],

                [
                    'label' => 'الأدلة الفرعية',
                    'url' => ['#'],
                    'items' => [
                        ['label' => Yii::t('app', 'Banks'), 'url' => ['bank/index', 'tag' => 'index']],
                        ['label' => Yii::t('app', 'Branches'), 'url' => ['branch/index', 'tag' => 'branch']],
                        ['label' => Yii::t('app', 'Offices'), 'url' => ['office/index', 'tag' => 'offices']],
                        ['label' => Yii::t('app', 'Cities'), 'url' => ['city/index', 'tag' => 'city']],
                        ['label' => Yii::t('app', 'jobs'), 'url' => ['job/index', 'tag' => 'jobs']],
                        ['label' => Yii::t('app', 'nationalits'), 'url' => ['nationality/index', 'tag' => 'nationalits']],
                        ['label' => Yii::t('app', 'marital-status'), 'url' => ['marital-status/index', 'tag' => 'marital-status']],
                        ['label' => Yii::t('app', 'Residence'), 'url' => ['residence/index', 'tag' => 'residence']],
                        ['label' => Yii::t('app', 'Residence Reason'), 'url' => ['residence-reason/index', 'tag' => 'residence-reason']],
                        // ['label' => Yii::t('app', 'Chronic Diseases'), 'url' => ['chronic-diseases/index', 'tag' => 'chronic-diseases']],
                        ['label' => Yii::t('app', 'Diseases'), 'url' => ['diseases/index', 'tag' => 'diseases']],
                        '<hr>',
                        ['label' => Yii::t('app', 'Disability Types'), 'url' => ['disability-type/index', 'tag' => 'disability-type']],
                        ['label' => Yii::t('app', 'Category Type'), 'url' => ['category-type/index', 'tag' => 'Category Type']],
                        ['label' => Yii::t('app', 'Wars'), 'url' => ['war/index', 'tag' => 'wars']],
                        ['label' => Yii::t('app', 'Family Types'), 'url' => ['family-type/index', 'tag' => 'Family Types']],
                        ['label' => Yii::t('app', 'Expenses'), 'url' => ['expenses/index', 'tag' => 'expenses']],


                    ]
                ],
                [
                    'label' => 'التقارير والاستفسارات',
                    'url' => ['#'],
                    'items' => [
                        // ['label' => Yii::t('app', 'Personals Report'), 'url' => ['personal/index', 'tag' => 'personal']],
                        ['label' => Yii::t('app', 'تقرير المبتورين'), 'url' => ['personal/index1', 'tag' => 'personal']],
                        ['label' => Yii::t('app', 'تقرير الاسري'), 'url' => ['personal/index2', 'tag' => 'personal']],
                        ['label' => Yii::t('app', 'Disability Report'), 'url' => ['disability/index', 'tag' => 'disability']],
                        ['label' => Yii::t('app', 'Family Report'), 'url' => ['family/index', 'tag' => 'family']],
                        ['label' => Yii::t('app', 'Treatment Report'), 'url' => ['treatment/index', 'tag' => 'treatment']],
                        ['label' => Yii::t('app', 'Doctor Report'), 'url' => ['doctor/index', 'tag' => 'doctor']],
                        ['label' => Yii::t('app', 'Finance Report'), 'url' => ['finance/index', 'tag' => 'finance']],
                        ['label' => Yii::t('app', 'Personals Diseases Report'), 'url' => ['personal-disease/index', 'tag' => 'Personal-disease']],
                        ['label' => Yii::t('app', 'Personals status Report'), 'url' => ['personal-status/index', 'tag' => 'Personal-status']],
                    ]
                ],
                [
                    'label' => 'الاحصائيات',
                    'url' => ['#'],
                    'items' => [
                        ['label' => Yii::t('app', 'By City'), 'url' => ['personal/bycity']],
                        ['label' => Yii::t('app', 'By Gender'), 'url' => ['personal/bygender']],
                        ['label' => Yii::t('app', 'By Job'), 'url' => ['personal/byjob']],
                        ['label' => Yii::t('app', 'By Nationality'), 'url' => ['personal/bynationality']],
                        ['label' => Yii::t('app', 'By Marital Status'), 'url' => ['personal/bymarital']],
                        ['label' => Yii::t('app', 'By Office'), 'url' => ['personal/byoffice']],
                        ['label' => Yii::t('app', 'By Blood'), 'url' => ['personal/byblood']],
                        '<hr>',
                        ['label' => Yii::t('app', 'By Disability'), 'url' => ['disability/bydisability']],
                        '<hr>',
                        ['label' => Yii::t('app', 'By Genderf'), 'url' => ['family/bygenderf']],

                    ]
                ],
                [
                    'label' => 'لوحة التحكم',
                    'url' => ['#'],
                    'items' => [
                        ['label' => Yii::t('app', 'Users'), 'url' => ['user/index', 'tag' => 'user']],
                        ['label' => Yii::t('app', 'تعريف الصلاحيات والادونات'), 'url' => ['auth-item/index', 'tag' => 'auth-item']],
                        ['label' => Yii::t('app', 'Company Infos'), 'url' => ['company-info/index', 'tag' => 'company']],
                        ['label' => Yii::t('app', 'Change Password'), 'url' => ['user/changepassword', 'tag' => 'change password']],
                        //  ['label' => Yii::t('app', 'ex'), 'url' => ['site/ex', 'tag' => 'ex']],
                    ]
                ],
                Yii::$app->user->isGuest
                ? ['label' => 'Login', 'url' => ['/site/login']]
                : '<li class="nav-item">'
                . Html::beginForm(['/site/logout'])
                . Html::submitButton(
                    'Logout (' . Yii::$app->user->identity->username . ')',
                    //['class' => 'nav-link btn btn-link logout pull-rigth']
                    ['class' => 'nav-link btn btn-link logout pull-right text-white']
                )
                . Html::endForm()
                . '</li>'
            ]
        ]);
        NavBar::end();
        ?>
    </header>

    <main id="main" class="flex-shrink-0" role="main">
        <div class="container">
            <?php if (!empty($this->params['breadcrumbs'])): ?>
                <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
            <?php endif ?>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    </main>

    <footer id="footer" class="mt-auto py-3 bg-light">
        <div class="container">
            <div class="row text-muted">
                <div class="col-md-6 text-center text-md-start">&copy; شركة التكنو لتقنية المعلومات <?= date('Y') ?>
                </div>
                <!-- <div class="col-md-6 text-center text-md-end"><?= NSR ?></div> -->
                <!-- <div class="col-md-6 text-center text-md-end"><a href="<?= NSR ?>"> قم بزيارة موقعنا الإلكتروني. </a> 
                 -->
                <div class="col-md-6 text-center text-md-end">قم بزيارة موقعنا الإلكتروني.</div>

            </div>



        </div>
        </div>
    </footer>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>