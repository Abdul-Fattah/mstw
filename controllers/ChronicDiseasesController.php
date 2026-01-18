<?php

namespace app\controllers;

use app\models\ChronicDiseases;
use app\models\ChronicDiseasesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii;

/**
 * ChronicDiseasesController implements the CRUD actions for ChronicDiseases model.
 */
class ChronicDiseasesController extends Controller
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
     * Lists all ChronicDiseases models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ChronicDiseasesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ChronicDiseases model.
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
     * Creates a new ChronicDiseases model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ChronicDiseases();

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
     * Updates an existing ChronicDiseases model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
            // Find the model you want to update
            $model = ChronicDiseases::findOne($id);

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
     * Deletes an existing ChronicDiseases model.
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
     * Finds the ChronicDiseases model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ChronicDiseases the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ChronicDiseases::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
