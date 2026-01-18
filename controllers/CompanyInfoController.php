<?php

namespace app\controllers;

use app\models\CompanyInfo;
use app\models\CompanyInfoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii;
use yii\web\UploadedFile;

/**
 * CompanyInfoController implements the CRUD actions for CompanyInfo model.
 */
class CompanyInfoController extends Controller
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
     * Lists all CompanyInfo models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new CompanyInfoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single CompanyInfo model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new CompanyInfo model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new CompanyInfo();
        if ($this->request->isPost) {
        if ($model->load($this->request->post())) {
           if (!is_dir("img/c_info")) {
            mkdir("img/c_info");
            $path = "img/c_info";
        }else{
            $path = "img/c_info";
        }
        
        $model->file = UploadedFile::getInstance($model,'file');
        $ext = substr(strrchr($model->file,'.'),1);
        
       if($ext != null)
        {        
          $uniqid= uniqid(); 
          $model->file->saveAs($path.'/'.$uniqid.'.'.$model->file->extension );   
          $model->path=$path.'/'.$uniqid.'.'.$model->file->extension;
        } 
        
        $model->save();

        return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
        $model->loadDefaultValues();
     }

    return $this->render('create', [
        'model' => $model,
     ]);

    }

    /**
     * Updates an existing CompanyInfo model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
            // Find the model you want to update
            $model = CompanyInfo::findOne($id);

            // Get the currently logged-in user's ID
            //$updatedByUserId = Yii::$app->user->id;
    
            if ($this->request->isPost) {
                if ($model->load($this->request->post())) {
                    if (!is_dir("img/c_info")) {
                        mkdir("img/c_info");
                        $path = "img/c_info";
                    }else{
                        $path = "img/c_info";
                    }
                    
                    $model->file = UploadedFile::getInstance($model,'file');
                    $ext = substr(strrchr($model->file,'.'),1);
                   if($ext != null)
                    {        
                      $uniqid= uniqid(); 
                      $model->file->saveAs($path.'/'.$uniqid.'.'.$model->file->extension );   
                      $model->path=$path.'/'.$uniqid.'.'.$model->file->extension;
                    } 
                   
                    $model->save(false);
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
    
            return $this->render('update', [
                'model' => $model,
            ]);
    }

    /**
     * Deletes an existing CompanyInfo model.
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
     * Finds the CompanyInfo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return CompanyInfo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = CompanyInfo::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
