<?php

namespace app\controllers;

use app\models\MaritalStatus;
use app\models\MaritalStatusSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii;
/**
 * MaritalStatusController implements the CRUD actions for MaritalStatus model.
 */
class MaritalStatusController extends Controller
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
     * Lists all MaritalStatus models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new MaritalStatusSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MaritalStatus model.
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
     * Creates a new MaritalStatus model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new MaritalStatus();

        // Get the currently logged-in user's ID
        $createdByUserId = Yii::$app->user->id;

        if ($this->request->isPost) {
        if ($model->load($this->request->post())) {
            // Set the user ID in the model
            $model->created_by = $createdByUserId;

              if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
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
     * Updates an existing MaritalStatus model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
          // Find the model you want to update
          $model = MaritalStatus::findOne($id);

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
     * Deletes an existing MaritalStatus model.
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
     * Finds the MaritalStatus model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return MaritalStatus the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MaritalStatus::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
