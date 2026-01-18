<?php

namespace app\controllers;

use app\models\Doctor;
use app\models\DoctorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii;

/**
 * DoctorController implements the CRUD actions for Doctor model.
 */
class DoctorController extends Controller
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
     * Lists all Doctor models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new DoctorSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Doctor model.
     * @param int $id رقم التسلسل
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
     * Creates a new Doctor model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Doctor();

        // Get the currently logged-in user's ID
        
        $createdByUserId = Yii::$app->user->id;
        $personalId = Yii::$app->request->get('personal');
        $disability= Yii::$app->request->get('disability');

        if ($this->request->isPost) {
        if ($model->load($this->request->post())) {

            $model->created_by = $createdByUserId;
            $model->personal = $personalId;
            $model->disability =$disability;

              if ($model->save()) {
                return $this->redirect(['create', 'personal' => $personalId = Yii::$app->request->get('personal'),
                'disability' =>$disability = yii::$app->request->get('disability')]);
            }
        }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Doctor model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id رقم التسلسل
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
          // Find the model you want to update
          $model = Doctor::findOne($id);

          // Get the currently logged-in user's ID
          $updatedByUserId = Yii::$app->user->id;
  
          if ($this->request->isPost) {
              if ($model->load($this->request->post())) {
                  // Set the user ID in the model
                  $model->updated_by = $updatedByUserId;
  
                  if ($model->save()) {
                      return $this->redirect(['view', 'id' => $model->id]);
                  }
              }
          }
  
          return $this->render('update', [
              'model' => $model,
          ]);
    }

    /**
     * Deletes an existing Doctor model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id رقم التسلسل
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Doctor model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id رقم التسلسل
     * @return Doctor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Doctor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
