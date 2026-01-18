<?php

namespace app\controllers;

use app\models\Bank;
use app\models\Branch;
use app\models\Disability;
use app\models\DisabilitySearch;
use app\models\DoctorSearch;
use app\models\FamilySearch;
use app\models\FinanceSearch;
use app\models\Image;
use app\models\Personal;
use app\models\PersonalSearch;
use app\models\TreatmentSearch;
use app\models\PersonalDiseaseSearch;
//use app\models\PersonalDiseaseSearch;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\PersonalStatusSearch;
use yii;
use app\models\PersonalStatus;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use kartik\depdrop\DepDrop;
/**
 * PersonalController implements the CRUD actions for Personal model.
 */
class PersonalController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Personal models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PersonalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionIndex1()
    {
        $searchModel = new PersonalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams, ['state' => 1]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionIndex2()
    {
        $searchModel = new PersonalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams, ['state' => 2]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    // public function actionIndex3()
    // {
    //     $searchModel = new PersonalSearch();
        
    //     // Using Yii's query building methods with array for condition
    //     $dataProvider = Personal::find()
    //         ->where(['not in', 'national_id', Personal::find()
    //             ->select('national_id')
    //             ->groupBy('national_id')
    //             ->having('COUNT(national_id) > 1')
    //         ])
    //         ->all();
    
    //     return $this->render('index', [
    //         'searchModel' => $searchModel,
    //         'dataProvider' => $dataProvider,
    //     ]);
    // }
   

public function actionIndex3()
{
    $searchModel = new PersonalSearch();

    $dataProvider = new ActiveDataProvider([
        'query' => Personal::find()->where(['not in', 'national_id', Personal::find()
            ->select('national_id')
            ->groupBy('national_id')
            ->having('COUNT(national_id) <= 1')
        ]),
    ]);

    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
    ]);
}

    


    /**
     * Displays a single Personal model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {//Disability

        $model = Personal::findOne($id);

       $disability = Disability::find()->where(['=','personal', $id])->all();
       $searchModel = new DisabilitySearch();
       $searchModel->personal = $id;
       $dataProvider = $searchModel->search($this->request->queryParams);

       $familySearchModel = new FamilySearch();
       $familySearchModel->personal = $id;
       $familyDataProvider = $familySearchModel->search($this->request->queryParams);

       $treatmentSearchModel = new TreatmentSearch();
       $treatmentSearchModel->personal = $id;
       $treatmentDataProvider = $treatmentSearchModel->search($this->request->queryParams);

       $doctorSearchModel = new DoctorSearch();
       $doctorSearchModel->personal = $id;
       $doctorDataProvider = $doctorSearchModel->search($this->request->queryParams);

       $financeSearchModel = new FinanceSearch();
       $financeSearchModel->personal = $id;
       $financeDataProvider = $financeSearchModel->search($this->request->queryParams);
       
       $PersonalDiseaseSearchModel = new PersonalDiseaseSearch();
       $PersonalDiseaseSearchModel->personal = $id;
       $PersonalDiseaseDataProvider = $PersonalDiseaseSearchModel->search($this->request->queryParams);


       $imgSearchModel = Image::find()->where(['=','personal', $id])->all();
     //  $imgDataProvider = $imgSearchModel->search($this->request->queryParams);



        return $this->render('view', [
            'model' => $model,//$this->findModel($id),
           'searchModel' => $searchModel,
           'dataProvider' => $dataProvider,
            'familySearchModel' => $familySearchModel,
            'familyDataProvider' => $familyDataProvider,
            'treatmentSearchModel' => $treatmentSearchModel,
            'treatmentDataProvider' => $treatmentDataProvider,
            'doctorSearchModel' => $doctorSearchModel,
            'doctorDataProvider' => $doctorDataProvider,
            'imgSearchModel' => $imgSearchModel,
            'financeSearchModel' => $financeSearchModel,
            'financeDataProvider' => $financeDataProvider,
            'PersonalDiseaseSearchModel' => $PersonalDiseaseSearchModel,
            'PersonalDiseaseDataProvider' => $PersonalDiseaseDataProvider,
            //'model' => $model,

            //'imgDataProvider' => $imgSearchModel,

        ]);
    }

    public function actionViewAll($id)
    {
       $disability = Disability::find()->where(['=','personal', $id])->all();
       $searchModel = new DisabilitySearch();
       $searchModel->personal = $id;
       $dataProvider = $searchModel->search($this->request->queryParams);

       $familySearchModel = new FamilySearch();
       $familySearchModel->personal = $id;
       $familyDataProvider = $familySearchModel->search($this->request->queryParams);

       $treatmentSearchModel = new TreatmentSearch();
       $treatmentSearchModel->personal = $id;
       $treatmentDataProvider = $treatmentSearchModel->search($this->request->queryParams);

       $doctorSearchModel = new DoctorSearch();
       $doctorSearchModel->personal = $id;
       $doctorDataProvider = $doctorSearchModel->search($this->request->queryParams);

        return $this->render('viewAll', [
            'model' => $this->findModel($id),
           'searchModel' => $searchModel,
           'dataProvider' => $dataProvider,
            'familySearchModel' => $familySearchModel,
            'familyDataProvider' => $familyDataProvider,
            'treatmentSearchModel' => $treatmentSearchModel,
            'treatmentDataProvider' => $treatmentDataProvider,
            'doctorSearchModel' => $doctorSearchModel,
            'doctorDataProvider' => $doctorDataProvider,
        ]);
    }

    /**
     * Creates a new Personal model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        
        $model = new Personal();
                // Get the currently logged-in user's ID
                //$createdByUserId = Yii::$app->user->id;

        if ($this->request->isPost) {
        if ($model->load($this->request->post())) {
           if (!is_dir("img/personal")) {
            mkdir("img/personal");
            $path = "img/personal";
        }else{
            $path = "img/personal";
        }

        $model->file = UploadedFile::getInstance($model,'file');
           //
           $ext = null;
           if ($model->file !== null) {
            $ext = substr(strrchr($model->file, '.'), 1);
        }
           //
       // $ext = substr(strrchr($model->file,'.'),1);
        
       if($ext != null)
        {        
          $uniqid= uniqid(); 
          $model->file->saveAs($path.'/'.$uniqid.'.'.$model->file->extension );   
          $model->image=$path.'/'.$uniqid.'.'.$model->file->extension;
        } 
        // if ($model->file !== null) {
        //     $ext = $model->file->extension;
        // }
        //$model->created_by = $createdByUserId;
        //$model->created_by =Yii::$app->user->identity->id;
        if (Yii::$app->user->isGuest) {
            return $this->redirect(Yii::$app->urlManager->createUrl(['site/login']));
        } else {
            $model->created_by = Yii::$app->user->identity->id;
        }

        $model->state = 1;

        $model->save(false);

        return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
        $model->loadDefaultValues();
     }

    return $this->render('create', [
        'model' => $model,
     ]);
    }

// //////
        public function actionCreatePrisoner()
        {

        $model = new Personal();
                // Get the currently logged-in user's ID
                //$createdByUserId = Yii::$app->user->id;

        if ($this->request->isPost) {
        if ($model->load($this->request->post())) {
            if (!is_dir("img/personal")) {
            mkdir("img/personal");
            $path = "img/personal";
        }else{
            $path = "img/personal";
        }

        $model->file = UploadedFile::getInstance($model,'file');
            //
            $ext = null;
            if ($model->file !== null) {
            $ext = substr(strrchr($model->file, '.'), 1);
        }
            //
        // $ext = substr(strrchr($model->file,'.'),1);

        if($ext != null)
        {        
            $uniqid= uniqid(); 
            $model->file->saveAs($path.'/'.$uniqid.'.'.$model->file->extension );   
            $model->image=$path.'/'.$uniqid.'.'.$model->file->extension;
        } 
        // if ($model->file !== null) {
        //     $ext = $model->file->extension;
        // }
        //$model->created_by = $createdByUserId;
        //$model->created_by =Yii::$app->user->identity->id;
        if (Yii::$app->user->isGuest) {
            return $this->redirect(Yii::$app->urlManager->createUrl(['site/login']));
        } else {
            $model->created_by = Yii::$app->user->identity->id;
        }

        $model->state = 2;

        $model->save(false);

        return $this->redirect(['view-all', 'id' => $model->id]);
            }
        } else {
        $model->loadDefaultValues();
        }

        return $this->render('create', [
        'model' => $model,
        ]);
        }
// //////



    /**
     * Updates an existing Personal model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
   
    // ///////
    public function actionUpdate($id)
    {
           // Find the model you want to update
           $model = Personal::findOne($id);

        //    Get the currently logged-in user's ID
          // $updatedByUserId = Yii::$app->user->identity->id;
   
           if ($this->request->isPost) {
               if ($model->load($this->request->post())) {
                
                   if (!is_dir("img/personal")) {
                       mkdir("img/personal");
                       $path = "img/personal";
                   }else{
                       $path = "img/personal";
                   }
                   
                   $model->file = UploadedFile::getInstance($model,'file');
                //
                $ext = null;
                if ($model->file !== null) {
                    $ext = substr(strrchr($model->file, '.'), 1);
                }
           //
                   //$ext = substr(strrchr($model->file,'.'),1);
                  if($ext != null)
                   {        
                     $uniqid= uniqid(); 
                     $model->file->saveAs($path.'/'.$uniqid.'.'.$model->file->extension );   
                     $model->image=$path.'/'.$uniqid.'.'.$model->file->extension;
                   } 
                   //$model->updated_by = $updatedByUserId;
                   //$model->updated_by =Yii::$app->user->identity->id;
                   if (Yii::$app->user->isGuest) {
                    return $this->redirect(Yii::$app->urlManager->createUrl(['site/login']));
                } else {
                    $model->updated_by = Yii::$app->user->identity->id;
                }
                   
                   $model->save(false);
                   //return $this->redirect(['view', 'id' => $model->id]); for one view
                               // Check the state and redirect accordingly
                        if ($model->state == 1) {
                            return $this->redirect(['view', 'id' => $model->id]);
                        } elseif ($model->state == 2) {
                            return $this->redirect(['view-all', 'id' => $model->id]);
                        }
               }
           }
   
           return $this->render('update', [
               'model' => $model,
           ]);
    }
    // ///////
    /**
     * Deletes an existing Personal model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Personal model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Personal the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Personal::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }


    
public function actionLoadChildDropdown()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $bank_id = Yii::$app->request->post('depdrop_parents'); // Use post instead of get

    if ($bank_id === null) {
        return ['output' => [], 'selected' => ''];
    }

 
                $childOptions = Branch::find()
            ->where(['bank' => $bank_id[0]])
            ->select(['id', 'name'])
            ->asArray()
            ->all();

    $output = [];
    foreach ($childOptions as $option) {
        $output[] = ['id' => $option['id'], 'name' => $option['name']];
    }

    return ['output' => $output, 'selected' => ''];
}

public function actionBycity()
{

    // City Statistics
    $bycity = Personal::find()
        ->joinWith('city0') 
        ->select(['city.name', 'COUNT(*) as count'])
        ->groupBy('city.name')
        ->asArray()
        ->all();
    

    return $this->render('bycity', [

        'bycity' => $bycity,
    ]);
}
public function actionByjob()
{

    // job Statistics
    $byjob = Personal::find()
        ->joinWith('job0') 
        ->select(['job.name', 'COUNT(*) as count'])
        ->groupBy('job.name')
        ->asArray()
        ->all();
    

    return $this->render('byjob', [

        'byjob' => $byjob,
    ]);
}
public function actionBygender()
{

    // gender Statistics
    $bygender = Personal::find()
        ->joinWith('gender0') 
        ->select(['gender.name', 'COUNT(*) as count'])
        ->groupBy('gender.name')
        ->asArray()
        ->all();
    

    return $this->render('bygender', [

        'bygender' => $bygender,
    ]);
}

public function actionBynationality()
{

    // gender Statistics
    $bynationality = Personal::find()
        ->joinWith('nationality0') 
        ->select(['nationality.name', 'COUNT(*) as count'])
        ->groupBy('nationality.name')
        ->asArray()
        ->all();
    

    return $this->render('bynationality', [

        'bynationality' => $bynationality,
    ]);
}
public function actionBymarital()
{

    // gender Statistics
    $bymarital = Personal::find()
        ->joinWith('maritalStatus') 
        ->select(['marital_status.name', 'COUNT(*) as count'])
        ->groupBy('marital_status.name')
        ->asArray()
        ->all();
    

    return $this->render('bymarital', [

        'bymarital' => $bymarital,
    ]);
}
public function actionByoffice()
{

    // byoffice Statistics
    $byoffice = Personal::find()
        ->joinWith('office0') 
        ->select(['office.name', 'COUNT(*) as count'])
        ->groupBy('office.name')
        ->asArray()
        ->all();
    

    return $this->render('byoffice', [

        'byoffice' => $byoffice,
    ]);
}
public function actionByblood()
{

    // byoffice Statistics
    $byblood = Personal::find()
        ->joinWith('blood0') 
        ->select(['blood_type.name', 'COUNT(*) as count'])
        ->groupBy('blood_type.name')
        ->asArray()
        ->all();
    

    return $this->render('byblood', [

        'byblood' => $byblood,
    ]);
}



}
