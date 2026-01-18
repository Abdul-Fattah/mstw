<?php

/** @var yii\web\View $this */

use app\models\Disability;
use app\widgets\Alert;
use dosamigos\chartjs\ChartJs;
use app\models\Personal;
use yii\helpers\Html;
use app\models\BloodType;
use app\models\war;



$this->title = 'نظام الطبي للعلاج';
?>

<div class="site-index"></div>

<!DOCTYPE html>
<html lang="ar" dir="rtl">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <h1><?= Html::encode($this->title) ?></h1> -->


    <!-- Font Awesome -->
    <link rel="stylesheet" href="../web/css/fontawesome-free/css/all.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../web/plugins/fontawesome-free/css/all.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <!-- <link rel="stylesheet" href="../web/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css"> -->
    <!-- iCheck -->
    <!-- <link rel="stylesheet" href="../web/plugins/icheck-bootstrap/icheck-bootstrap.min.css"> -->
    <!-- JQVMap -->
    <!-- <link rel="stylesheet" href="../web/plugins/jqvmap/jqvmap.min.css"> -->
    <!-- overlayScrollbars -->
    <!-- <link rel="stylesheet" href="../web/plugins/overlayScrollbars/css/OverlayScrollbars.min.css"> -->
    <!-- Daterange picker -->
    <!-- <link rel="stylesheet" href="../web/plugins/daterangepicker/daterangepicker.css"> -->
    <!-- summernote -->
    <!-- <link rel="stylesheet" href="../web/plugins/summernote/summernote-bs4.min.css"> -->
    <!-- Theme style -->
    <link rel="stylesheet" href="../web/css/index.adminlte.css">
    <link rel="stylesheet" href="../web/css/index.adminlte.min.css">
    <!-- <link rel="stylesheet" href="../web/css/index.adminlte.css.map">
    <link rel="stylesheet" href="../web/css/index.adminlte.min.css.map"> -->
    <!-- Ionicons -->

    <!-- <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css"> -->

    <!-- 
للمصابين:

أيقونة "fas fa-user-injured": تصور شخصًا مصابًا.
أيقونة "fas fa-hospital": تصور مستشفى أو مركز صحي.
أيقونة "fas fa-ambulance": تصور سيارة إسعاف.
للمبتورين:

أيقونة "fas fa-wheelchair": تصور كرسي متحرك.
أيقونة "fas fa-prosthetic-leg": تصور ساق صناعية.
أيقونة "fas fa-crutch": تصور عكاز.
للأسري:

أيقونة "fas fa-home": تصور منزل أو مأوى.
أيقونة "fas fa-heart": تصور قلب، رمز للرعاية والمحبة.
أيقونة "fas fa-hands-helping": تصور يدين تمدان للمساعدة.
<i class="fa-solid fa-handcuffs"></i>
     -->

</head>
<div class="row">

    <br>

    <br>


    <!-- this adminlte card -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-lg">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">الملفات التي تم تسجيلها</span>
                    <span class="info-box-number">
                        <?php
                        $bypersonal = Personal::find()
                            ->select(['COUNT(*) as count'])
                            ->asArray()
                            ->all();
                        // Access the count value from the result
                        $count = $bypersonal[0]['count'];
                        // Output the count
                        echo $count;
                        ?>
                    </span>
                    <div class="info-box-footer">
                        <a href="?r=personal%2Findex" class="small-box-footer"><i class="fas fa-arrow-circle-left"></i>
                            للمزيد </a>
                    </div>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>


        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-lg">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-user-injured"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">المبتورين</span>
                    <span class="info-box-number">
                        <?php
                        $bypersonal = Personal::find()
                            ->select(['COUNT(*) as count'])
                            ->where(['state' => 1])
                            ->asArray()
                            ->all();
                        // Access the count value from the result
                        $count = $bypersonal[0]['count'];
                        // Output the count
                        echo $count;
                        ?>
                    </span>
                    <div class="info-box-footer">
                        <a href="?r=personal%2Findex1" class="small-box-footer"><i class="fas fa-arrow-circle-left"></i>
                            للمزيد </a>

                    </div>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-lg">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-user-friends"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">الاسري</span>
                    <span class="info-box-number">
                        <?php
                        $bypersonal = Personal::find()
                            ->select(['COUNT(*) as count'])
                            ->where(['state' => 2])
                            ->asArray()
                            ->all();
                        // Access the count value from the result
                        $count = $bypersonal[0]['count'];
                        // Output the count
                        echo $count;
                        ?>
                    </span>
                    <div class="info-box-footer">
                        <a href="?r=personal%2Findex2" class="small-box-footer"><i class="fas fa-arrow-circle-left"></i>
                            للمزيد </a>
                    </div>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>


        <!-- /.col -->

        <!-- /.col -->

        <!-- fix for small devices only -->
        <!-- <div class="clearfix hidden-md-up"></div> -->

        <!-- /.col -->

        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box shadow-lg">
                <span class="info-box-icon bg-info"><i class="fas fa-user"></i> <i class="fas fa-clone"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">المصابين تم تسجيلهم اكثر من مرة </span>
                    <span class="info-box-number">

                        <?php
                        // $count = (int) Personal::find()
                        //     ->select(['COUNT(DISTINCT national_id) AS count'])
                        //     ->where([
                        //         'not in',
                        //         'national_id',
                        //         Personal::find()
                        //             ->select(['national_id'])
                        //             ->groupBy('national_id')
                        //             ->having('COUNT(national_id) <= 1')
                        //     ])
                        //     ->scalar();
                        
                        // Count logic directly in the view
                        // Count logic directly in the view
                        $count = (int) \app\models\Personal::find()
                            ->where([
                                'in',
                                'national_id',
                                \app\models\Personal::find()
                                    ->select(['national_id'])
                                    ->groupBy('national_id')
                                    ->having('COUNT(national_id) > 1')
                            ])
                            ->count();

                        // Output the count
                        echo $count;

                        // Output the count
                        
                        ?>


                    </span>
                    <div class="info-box-footer">
                        <a href="?r=personal%2Findex3" class="small-box-footer"><i class="fas fa-arrow-circle-left"></i>
                            للمزيد </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <!-- end card -->
    <div class="clearfix hidden-md-up"></div>
    <!-- ============================================= -->

    <div class="row">

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-lg">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-calendar-check"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">حالات الملفات التي فاتت تاريخهم</span>
                    <span class="info-box-number">

                        <?php
                        // Count logic directly in the view for records with a date that has passed
                        $dateCount = (int) \app\models\PersonalStatus::find()
                            ->where(['<', 'status_date', date('Y-m-d')]) // replace 'your_date_column' with the actual column name
                            ->count();

                        // Output the count
                        echo $dateCount;
                        ?>
                    </span>
                    <div class="info-box-footer">
                        <a href="?r=personal-status%2Findex4" class="small-box-footer"><i
                                class="fas fa-arrow-circle-left"></i> للمزيد </a>
                    </div>
                </div>

            </div>

        </div>


        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box shadow-lg">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user-check"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">نسبة المبتورين من المسجلين</span>
                    <span class="info-box-number">

                        <?php
                        // Count of "المبتورين" (state = 1)
                        $countAlAsri = Personal::find()->where(['state' => 1])->count();

                        // Total count
                        $totalCount = Personal::find()->count();

                        // Calculate the percentage
                        //$percentage = ($countAlAsri / $totalCount) * 100;
                        $totalCount = $totalCount ?? 0;      // لو غير معرف، اجعله صفر
                        $countAlAsri = $countAlAsri ?? 0;    // لو غير معرف، اجعله صفر
                        
                        $percentage = ($totalCount != 0) ? ($countAlAsri / $totalCount * 100) : 0;


                        // Output the count and percentage
                        echo $countAlAsri . ' (' . number_format($percentage, 2) . '%)';
                        ?>
                    </span>
                    <div class="info-box-footer">
                        <a href="" class="small-box-footer"><i class="fas circle-left"></i></a>
                    </div>
                </div>

            </div>

        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box shadow-lg">
                <span class="info-box-icon bg-warning"><i class="fas fa-lock"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">نسبة الاسري من المسجلين</span>
                    <span class="info-box-number">

                        <?php
                        // Count of "المبتورين" (state = 1)
                        $countAlAsri = Personal::find()->where(['state' => 2])->count();

                        // Total count
                        $totalCount = Personal::find()->count();

                        // Calculate the percentage
                        //$percentage = ($countAlAsri / $totalCount) * 100;
                        $totalCount = $totalCount ?? 0;      // لو غير معرف، اجعله صفر
                        $countAlAsri = $countAlAsri ?? 0;    // لو غير معرف، اجعله صفر
                        
                        $percentage = ($totalCount != 0) ? ($countAlAsri / $totalCount * 100) : 0;


                        // Output the count and percentage
                        echo $countAlAsri . ' (' . number_format($percentage, 2) . '%)';
                        ?>
                    </span>
                    <div class="info-box-footer">
                        <a href="" class="small-box-footer"><i class="fas circle-left"></i></a>
                    </div>
                </div>

            </div>

        </div>
        <!-- /.col -->
        <!-- <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box shadow-lg">
              <span class="info-box-icon bg-danger"><i class="far fa-star"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Shadows</span>
                <span class="info-box-number">Large</span>
              </div>
            
            </div>
            
          </div> -->
        <!-- /.col -->
    </div>
    <!--  -->

    <hr>
    <style>
        hr {
            border: none;
            height: 1px;
            background-color: black;
        }
    </style>
    <br>

    <!--  -->

    <div class="col-md-6">
        <?php

        /// gender
        // Chart data (bygender)
        $bygenderData = Personal::find()
            ->joinWith('gender0')
            ->select(['gender.name', 'COUNT(*) as count'])
            ->groupBy('gender.name')
            ->asArray()
            ->all();


        // Chart configuration with custom bar color
        $chartData = [
            'labels' => array_column($bygenderData, 'name'),
            'datasets' => [
                [
                    'label' => 'الجنس',
                    'backgroundColor' => ['#FF6384', '#36A2EB', '#FFCE56', '#4CAF50', '#FF5733', '#8E44AD', '#3498DB'], // Specify your desired color here
                    'borderColor' => ['#FF6384', '#36A2EB', '#FFCE56', '#4CAF50', '#FF5733', '#8E44AD', '#3498DB'], //'rgba(75, 192, 192, 1)', // Specify border color if needed
                    'borderWidth' => 1, // Specify border width if needed
                    'data' => array_column($bygenderData, 'count'),
                ],
            ],
        ];

        echo ChartJs::widget([
            'type' => 'doughnut', // or 'line','bar','radar','polarArea','bubble','scatter','horizontalBar','doughnut','pie'
            'options' => ['height' => 250, 'width' => 400], // Adjust height and width as needed
            'data' => $chartData,
        ]);
        ?>

    </div>

    <div class="col-md-6">

        <?php

        /// bydisability
        // Chart data (bydisability)
        $bydisability = Disability::find()
            ->joinWith('disabilityType')
            ->select(['disability_type.name', 'COUNT(*) as count'])
            ->groupBy('disability_type.name')
            ->asArray()
            ->all();

        $labels = [];
        foreach ($bydisability as $data) {
            $labels[] = $data['name'];
        }
        // var_dump($count);
        // var_dump($bestCustomer);
        


        echo ChartJs::widget([
            'options' => [
                'height' => 250,
                'width' => 400,
                'style' => "display: block; box-sizing: border-box; height: 400px; width: 800px;",
            ],
            'type' => 'bar',
            'clientOptions' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'fontSize' => 12,
                        'fontColor' => "#425062",
                    ],
                ],
                'tooltips' => [
                    'enabled' => true,
                    'intersect' => true,
                ],
                'hover' => [
                    'mode' => true,
                ],
                'maintainAspectRatio' => true,
                'scales' => [
                    'yAxes' => [
                        [
                            'ticks' => [
                                'beginAtZero' => true,
                                'precision' => '0',
                            ],
                        ],
                    ],
                ],
            ],
            'data' => [
                'labels' => array_column($bydisability, 'name'),
                'datasets' => [
                    [
                        'data' => array_column($bydisability, 'count'),
                        'label' => 'بيانات الاصابات', //Yii::t('app', 'Number Of Occurrences'), // You can customize the label
                        //  'label' => 'foreach ($bydisability as $data) {$labels[] = $data["name"];}',
                        'backgroundColor' => ['#1d96f6', '#631a78', '#10bad1', '#de5c79', '#e907c4', '#74107d', '#f15932', '#c4520b', '#ef409f', '#b5d6dc', '#fa9c45', '#631a78', '#1d96f6'],
                        'borderColor' => ['#fff', '#fff', '#fff'],
                        'borderWidth' => 2,
                        'hoverBorderColor' => ["#999", "#999", "#999"],
                    ],
                ],
            ],
        ]);

        ?>

    </div>
</div>
<br>
<hr>
<div class="row">
    <div class="col-md-6">



        <?php

        $bywar = Disability::find()
            ->joinWith('war0')
            ->select(['war.name', 'COUNT(*) as count'])
            ->groupBy('war.name')
            ->asArray()
            ->all();

        echo ChartJs::widget([
            'options' => [
                'height' => 300,
                'width' => 400,
            ],
            'type' => 'pie', //'line','bar','radar','polarArea','bubble','scatter','horizontalBar','doughnut','pie'
            'clientOptions' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'fontSize' => 12,
                        'fontColor' => "#425062",
                    ]
                ],
                'tooltips' => [
                    'enabled' => true,
                    'intersect' => true
                ],
                'hover' => [
                    'mode' => true
                ],
                'maintainAspectRatio' => true,
                'scales' => [
                    'yAxes' => [
                        [
                            'ticks' => [
                                'beginAtZero' => true,
                                'precision' => '0'
                            ]
                        ]
                    ]
                ]
            ],
            'data' => [
                'labels' => array_column($bywar, 'name'),
                'datasets' => [
                    [
                        'data' => array_column($bywar, 'count'),
                        'label' => array_column($bywar, 'name'), //Yii::t('app', 'Number Of Occurrences'), // You can customize the label
                        'backgroundColor' => ['#1d96f6', '#631a78', '#10bad1', '#de5c79', '#e907c4', '#74107d', '#f15932', '#c4520b', '#ef409f', '#b5d6dc', '#fa9c45', '#631a78', '#1d96f6'],
                        'borderColor' => ['#fff', '#fff', '#fff'],
                        'borderWidth' => 2,
                        'hoverBorderColor' => ["#999", "#999", "#999"],
                    ],
                ],
            ],
        ]);
        ?>
    </div>

    <div class="col-md-6">

        <?php
        $bystat = personal::find()
            ->joinWith('status0')
            ->select(['status.name', 'COUNT(*) as count'])
            ->groupBy('status.name')
            ->asArray()
            ->all();

        echo ChartJs::widget([
            'options' => [
                'height' => 300,
                'width' => 400,
            ],
            'type' => 'horizontalBar',
            'clientOptions' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'fontSize' => 12,
                        'fontColor' => "#425062",
                    ]
                ],
                'tooltips' => [
                    'enabled' => true,
                    'intersect' => true
                ],
                'hover' => [
                    'mode' => true
                ],
                'maintainAspectRatio' => true,
                'scales' => [
                    'yAxes' => [
                        [
                            'ticks' => [
                                'beginAtZero' => true, // Start from 1
                                'min' => 1,
                                'precision' => 0
                            ]
                        ]
                    ]
                ]
            ],
            'data' => [
                'labels' => array_column($bystat, 'name'),
                'datasets' => [
                    [
                        'data' => array_column($bystat, 'count'),
                        'label' => 'حالات الملفات',
                        'backgroundColor' => ['#1d96f6', '#631a78', '#10bad1', '#de5c79', '#e907c4', '#74107d', '#f15932', '#c4520b', '#ef409f', '#b5d6dc', '#fa9c45', '#631a78', '#1d96f6'],
                        'borderColor' => ['#fff', '#fff', '#fff'],
                        'borderWidth' => 2,
                        'hoverBorderColor' => ["#999", "#999", "#999"],
                    ],
                ],
            ],
        ]);
        ?>

    </div>



</div>