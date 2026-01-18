<?php

use app\models\Family;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Disability;
use yii\widgets\Pjax;
use app\models\Treatment;
use barcode\barcode\BarcodeGenerator as BarcodeGenerator;

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../web/css/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../web/css/adminlte.min.css">
   

</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3">

                        <!-- Profile Image -->
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    <img class="profile-user-img img-fluid img-circle" src="<?= $model->image ?>" alt="User profile picture">
                                </div>

                                <h3 class="profile-username text-center"><?= $model->name ?></h3>

                                <!-- <p class="text-muted text-center"><?= $model->barcode ?></p> -->
                                                            
                          <html><div id="showBarcode"></div></html> 
                                 <?php $optionsArray = [
                                'elementId'=> 'showBarcode', /* div or canvas id*/
                                'value'=> $model->barcode, /* value for EAN 13 be careful to set right values for each barcode type */
                                'type'=>'code39',/*supported types  ean8, ean13, upc, std25, int25, code11, code39, code93, code128, codabar, msi, datamatrix*/

                                ];
                                echo barcode\barcode\BarcodeGenerator::widget($optionsArray);?>
                                

                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b class="float-right"><?php echo Yii::t('app', 'Date Of Birth') ?></b> <a class="float-left"><?= $model->date_of_birth ?></a>
                                    </li>
                                    <li class="list-group-item">
                                        <b class="float-right"><?php echo Yii::t('app', 'Phone') ?></b> <a class="float-left"><?= $model->phone ?></a>
                                    </li>
                                    <li class="list-group-item">
                                        <b class="float-right"><?php echo Yii::t('app', 'National ID') ?></b> <a class="float-left"><?= $model->national_id ?></a>
                                    </li>
                                </ul>
                                <b><?= Html::a(Yii::t('app', 'More'), ['view-all', 'id' => $model->id], ['class' => 'btn btn-primary btn-block']) ?></b>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->

                        <!-- About Me Box -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title float-right"><?php echo Yii::t('app', 'Address Information') ?></h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b class="float-right"><?php echo Yii::t('app', 'City') ?></b> <a class="float-left"><?= $model->city0->name ?></a>
                                    </li>
                                    <li class="list-group-item">
                                        <b class="float-right"><?php echo Yii::t('app', 'Locality') ?></b> <a class="float-left"><?= $model->locality ?></a>
                                    </li>
                                    <li class="list-group-item">
                                        <b class="float-right"><?php echo Yii::t('app', 'Nearest Point') ?></b> <a class="float-left"><?= $model->nearest_point ?></a>
                                    </li>
                                </ul>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                    <div class="col-md-9">
                    <p>
                        <div class="row">
                            <div class="col-md-9">
                                <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                                <?= Html::a(Yii::t('app', 'Personal Disease'), ['/personal-disease/create', 'personal' => $model->id], ['class' => 'btn btn-dark']) ?>
                                <?= Html::a(Yii::t('app', 'Create Disability'), ['/disability/create', 'personal' => $model->id], ['class' => 'btn btn-warning']) ?>
                                <?= Html::a(Yii::t('app', 'Create Family'), ['/family/create', 'personal' => $model->id], ['class' => 'btn btn-success']) ?>
                                <?= Html::a(Yii::t('app', 'Finance'), ['/finance/create', 'personal' => $model->id], ['class' => 'btn btn-info']) ?>
                                <?= Html::a(Yii::t('app', 'تسجيل حالة ملف'), ['/personal-status/create', 'personal' => $model->id], ['class' => 'btn btn-warning']) ?>
                                <?= Html::a(Yii::t('app', 'Uploaded File'), ['/image/create', 'personal' => $model->id], ['class' => 'btn btn-secondary']) ?>

                            </div>

                            <div class="col-md-3">
                                <div class="row">
                                    <div class="col-md-9">
                                    </div>
                                    <div class="col-md-3">
                                        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
                                            'class' => 'btn btn-danger',
                                            'data' => [
                                                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    </div>
                                </div>
                            </div>
                            </p>
                            <br>
                        <div class="card">
                            <div class="card-header p-2">
                                <h1 class="card-title float-right"><?php echo Yii::t('app', 'Disabilities') ?></h1>
                                </b> </b>
                            </div><!-- /.card-header -->
                            <div class="user-block">
                                <?= GridView::widget([
                                    'dataProvider' => $dataProvider,
                                    'filterModel' => $searchModel,
                                    'summary' => '',
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],

                                        [
                                            'attribute' => 'disability_type',
                                            'label' => Yii::t('app', 'Disability Type Name'),
                                            'value' => function ($model) {
                                                return $model->disabilityType->name;
                                            },
                                        ],
                                        'disability_descr',
                                        'disability_data',
                                        [
                                            'attribute' => 'war',
                                            'label' => Yii::t('app', 'War Name'),
                                            'value' => function ($model) {
                                                if ($model->war0 !== null) {
                                                    return $model->war0->name;
                                                } else {
                                                    return '<span style="color: red;">(لم يحدد)</span>';
                                                }
                                            },
                                            'format' => 'raw',
                                        ],
                                        [
                                            'attribute' => Yii::t('app', 'Update Disability'),
                                            'format' => 'raw',
                                            'value' => function ($model, $key, $index, $column) {
                                                return Html::a(
                                                    'تعديل',
                                                    Url::to(['disability/update',  'id' => $model->id]),
                                                    [
                                                        'id' => 'modalButton',
                                                        'data-pjax' => true,
                                                        'action' => Url::to(['disability/update', 'id' => $model->id]),
                                                        'class' => 'button btn btn-info',
                                                    ]
                                                );
                                            }
                                        ],
                                        [
                                            'attribute' => Yii::t('app', 'Delete Disability'),
                                            'format' => 'raw',
                                            'value' => function ($model, $key, $index, $column) {
                                                return Html::a(
                                                    'حذف',
                                                    Url::to(['disability/delete', 'id' => $model->id]),
                                                    [
                                                        'id' => 'modalButton',
                                                        'data-pjax' => true,
                                                        'action' => Url::to(['disability/delete', 'id' => $model->id]),
                                                        'data' => [
                                                            'confirm' => 'هل أنت متأكد من حذف هذا السجل؟',
                                                            'method' => 'post',
                                                        ],
                                                        'class' => 'button btn btn-danger',
                                                    ]
                                                );
                                        
                                                // return $deleteButton;
                                            }
                                        ],
                                        
                                        [
                                            'attribute' => Yii::t('app', 'Treatment'),
                                            'format' => 'raw',
                                            'value' => function ($model, $key, $index, $column) {
                                                return Html::a(
                                                    'عرض',
                                                    Url::to(['treatment/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                                    [
                                                        'id' => 'modalButton',
                                                        'data-pjax' => true,
                                                        'action' => Url::to(['treatment/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                                        'class' => 'button btn btn-primary',
                                                    ]
                                                );
                                            }
                                        ],


                                        [
                                            'attribute' => Yii::t('app', 'Doctor'),
                                            'format' => 'raw',
                                            'value' => function ($model, $key, $index, $column) {
                                                return Html::a(
                                                    'عرض',
                                                    Url::to(['doctor/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                                    [
                                                        'id' => 'modalButton',
                                                        'data-pjax' => true,
                                                        'action' => Url::to(['doctor/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                                        'class' => 'button btn btn-success',
                                                    ]
                                                );
                                            }
                                        ],
                                        // [
                                        //     'attribute' => Yii::t('app', 'Finance'),
                                        //     'format' => 'raw',
                                        //     'value' => function ($model, $key, $index, $column) {
                                        //         return Html::a(
                                        //             'عرض',
                                        //             Url::to(['finance/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                        //             [
                                        //                 'id' => 'modalButton',
                                        //                 'data-pjax' => true,
                                        //                 'action' => Url::to(['doctor/create', 'personal' => $model->personal, 'disability' => $model->id]),
                                        //                 'class' => 'button btn btn-info',
                                        //             ]
                                        //         );
                                        //     }
                                        // ],
                                    ],
                                ]); ?>
                            </div>                       
                            <hr>
                            <!-- /.user-block -->
                            <div class="card-header p-2">
                                <b> <b>
                                        <h1 class="card-title float-right"><?php echo Yii::t('app', 'Families') ?></h1>
                                    </b> </b>
                            </div><!-- /.card-header -->
                            <div class="post clearfix">
                                <div class="user-block">
                                    <!-- Family -->
                                    <?= GridView::widget(
                                        [
                                            'dataProvider' => $familyDataProvider,
                                            'filterModel' => $familySearchModel,
                                            'summary' => '',
                                            'columns' => [
                                                ['class' => 'yii\grid\SerialColumn'],
                                                [
                                                    'attribute' => 'name',
                                                    'label' => Yii::t('app', 'Name'),
                                                    'value' => function ($model) {
                                                        return $model->name;
                                                    },
                                                ],
                                                [
                                                    'attribute' => 'national_id',
                                                    'label' => Yii::t('app', 'National ID'),
                                                    'value' => function ($model) {
                                                        return $model->national_id;
                                                    },
                                                ],
                                                [
                                                    'attribute' => 'family_type',
                                                    'label' => Yii::t('app', 'Family Type'),
                                                    'value' => function ($model) {
                                                        return $model->familyType->name;
                                                    },
                                                ],
                                                [
                                                    'attribute' => 'gender',
                                                    'label' => Yii::t('app', 'Gender'),
                                                    'value' => function ($model) {
                                                        return $model->gender0->name;
                                                    },
                                                ],
                                                [
                                                    'attribute' => Yii::t('app', 'Update Family'),
                                                    'format' => 'raw',
                                                    'value' => function ($model, $key, $index, $column) {
                                                        return Html::a(
                                                            'تعديل',
                                                            Url::to(['family/update',  'id' => $model->id]),
                                                            [
                                                                'id' => 'modalButton',
                                                                'data-pjax' => true,
                                                                'action' => Url::to(['family/update', 'id' => $model->id]),
                                                                'class' => 'button btn btn-info',
                                                            ]
                                                        );
                                                    }
                                                ],
                                                [
                                                    'attribute' => Yii::t('app', 'Delete Family'),
                                                    'format' => 'raw',
                                                    'value' => function ($model, $key, $index, $column) {
                                                        return Html::a(
                                                            'حذف',
                                                            Url::to(['family/delete', 'id' => $model->id]),
                                                            [
                                                                'id' => 'modalButton',
                                                                'data-pjax' => true,
                                                                'action' => Url::to(['family/delete', 'id' => $model->id]),
                                                                'data' => [
                                                                    'confirm' => 'هل أنت متأكد من حذف هذا السجل؟',
                                                                    'method' => 'post',
                                                                ],
                                                                'class' => 'button btn btn-danger',
                                                            ]
                                                        );
                                                
                                                        // return $deleteButton;
                                                    }
                                                ],
                                            ]
                                        ],
                                    ); ?>
                                    <!-- im -->
                                </div>
                            </div>
                            <hr>
                            <!-- /.user-block -->
                            <div class="card-header p-2">
                                <b> <b>
                                        <h1 class="card-title float-right"><?php echo Yii::t('app', 'PersonalDiseases') ?></h1>
                                    </b> </b>
                            </div><!-- /.card-header -->
                            <div class="post clearfix">
                                <div class="user-block">
                                    <!-- Family -->
                                    <?= GridView::widget(
                                        [
                                            'dataProvider' => $PersonalDiseaseDataProvider,
                                            'filterModel' => $PersonalDiseaseSearchModel,
                                            'summary' => '',
                                            'columns' => [
                                                ['class' => 'yii\grid\SerialColumn'],
                                                [
                                                    'attribute' => 'diseases',
                                                    'label' => Yii::t('app', 'Diseases'),
                                                    'value' => function ($model) {
                                                        return $model->diseases0->name;
                                                    },
                                                ],
                                                [
                                                    'attribute' => Yii::t('app', 'Update Personal Disease'),
                                                    'format' => 'raw',
                                                    'value' => function ($model, $key, $index, $column) {
                                                        return Html::a(
                                                            'تعديل',
                                                            Url::to(['personal-disease/update',  'id' => $model->id]),
                                                            [
                                                                'id' => 'modalButton',
                                                                'data-pjax' => true,
                                                                'action' => Url::to(['personal-disease/update', 'id' => $model->id]),
                                                                'class' => 'button btn btn-info',
                                                            ]
                                                        );
                                                    }
                                                ],
                                            ]
                                        ],
                                    ); ?>
                                    <!-- im -->
                                </div>
                            </div>
                            <hr>

                                 <!-- /.user-block -->
                                 <div class="card-header p-2">
                                <b> <b>
                                        <h1 class="card-title float-right"><?php echo Yii::t('app', 'Treatment') ?></h1>
                                    </b> </b>
                            </div><!-- /.card-header -->
                            <div class="post clearfix">
                                <div class="user-block">
                                    <?= GridView::widget([
                                        'dataProvider' => $treatmentDataProvider,
                                        'filterModel' => $treatmentSearchModel,
                                        'summary' => '',
                                        'columns' => [
                                            ['class' => 'yii\grid\SerialColumn'],
                                

                                            [
                                                'attribute' => 'disability0.disability_data',
                                                'label' => Yii::t('app', 'Disability Date'),
                                                'value' => function ($model) {
                                                    if ($model->disability0 !== null) {
                                                        return $model->disability0->disability_data;
                                                    } else {
                                                        return '<span style="color: red;">(لم يحدد)</span>';
                                                    }
                                                },
                                                'format' => 'raw', 
                                            ],
                                            [
                                                'attribute' => Yii::t('app', 'Update Treatment'),
                                                'format' => 'raw',
                                                'value' => function ($model, $key, $index, $column) {
                                                    return Html::a(
                                                        'تعديل',
                                                        Url::to(['treatment/update',  'personal' => $model->personal, 'id' => $model->id]),
                                                        [
                                                            'id' => 'modalButton',
                                                            'data-pjax' => true,
                                                            'action' => Url::to(['treatment/update',  'personal' => $model->personal, 'id' => $model->id]),
                                                            'class' => 'button btn btn-info',
                                                        ]
                                                    );
                                                },
                                            ],

//],
// 
// 
                                        
                                        ],
                                    ]); ?>
                                
                                </div>
                            </div>
                            <hr>
                   
                            <!-- /.user-block -->
                            <div class="card-header p-2">
                                <b> <b>
                                        <h1 class="card-title float-right"><?php echo Yii::t('app', 'Diagnosis') ?></h1>
                                    </b> </b>
                            </div><!-- /.card-header -->
                            <div class="post clearfix">
                                <div class="user-block">
                                    <?= GridView::widget([
                                        'dataProvider' => $doctorDataProvider,
                                        'filterModel' => $doctorSearchModel,
                                        'summary' => '',
                                        'columns' => [
                                            ['class' => 'yii\grid\SerialColumn'],
                                            'final_diagnosis:ntext',
                                            [
                                                'attribute' => 'reviewed',
                                                'label' => Yii::t('app', 'Reviewed'),
                                                'value' => function ($model) {
                                                    return $model->reviewed == 1 ? 'نعم' : 'لا';
                                                },
                                                'format' => 'raw', // Use 'raw' format to interpret the value as HTML
                                            ],
                                        ],
                                    ]); ?>
                                </div>
                            </div>
                           <!-- /.user-block -->
                          <div class="card-header p-2">
                                <b> <b>
                                        <h1 class="card-title float-right"><?php echo Yii::t('app', 'Finance') ?></h1>
                                    </b> </b>
                            </div><!-- /.card-header -->
                            <div class="post clearfix">
                                <div class="user-block">
                                <?= GridView::widget([
                                    'dataProvider' => $financeDataProvider,
                                    'filterModel' => $financeSearchModel,
                                    'summary'=>'',
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],

                                    // 'id',
                                        // 'personal',
                                    //  'expenses',
                                    [
                                        'attribute' => 'expenses',
                                        'label' => Yii::t('app', 'Expenses'),
                                        'value' => function ($model) {
                                        // Check if the relation is not null before accessing the "name" property
                                        if ($model->expenses0 !== null) {
                                            return $model->expenses0->name;
                                                } else {
                                                    return '<span style="color: red;">(لم يحدد)</span>';
                                                }
                                            },
                                            'format' => 'raw', // Ensure that HTML formatting is rendered
                                
                                    ],
                                        'finance_date',
                                        'finance_value',
                                        //'note:ntext',

                                    ],
                                ]); ?>
                                </div>
                            </div>

                            <div class="user-block">
                                <div>
                                    <i class="fas fa-camera bg-purple"></i>

                                    <div class="timeline-item">
                                        <span class="time"><i class="far fa-clock"></i></span>

                                        <h3 class="timeline-header"><a href="#"></a> المرفقات </h3>

                                        <div class="timeline-body">
                                            <?php foreach ($imgSearchModel as $key => $value) : ?>

                                                <a href="<?= $value["path"] ?> " target="_blank"><img src=<?= $value['path'] ?>></a>
                                            <?php endforeach; ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- /.tab-content -->
                    </div><!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
    </div>
    <!-- /.row -->
    </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    </div>
    <!-- ./wrapper -->
</body>

</html>