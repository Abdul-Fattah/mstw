<?php

namespace app\controllers;

use app\models\PersonalStatus;
use app\models\PersonalStatusSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii;

/**
 * PersonalStatusController implements the CRUD actions for PersonalStatus model.
 */
class PersonalStatusController extends Controller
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
     * Lists all PersonalStatus models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PersonalStatusSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionIndex4()
    {
        $searchModel = new PersonalStatusSearch();

        // Use ActiveDataProvider to set up the data provider
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => PersonalStatus::find()->where(['<', 'status_date', date('Y-m-d')]),
            // You can configure additional options here if needed
        ]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PersonalStatus model.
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
     * Creates a new PersonalStatus model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        
        // $model = new PersonalStatus();

        // if ($this->request->isPost) {
        //     if ($model->load($this->request->post()) && $model->save()) {
        //         return $this->redirect(['view', 'id' => $model->id]);
        //     }
        // } else {
        //     $model->loadDefaultValues();
        // }

        // return $this->render('create', [
        //     'model' => $model,
        // ]
        $model = new PersonalStatus();

        // Get the personal ID from the URL parameters
      $personalId = Yii::$app->request->get('personal');


    // Get the currently logged-in user's ID
    $createdByUserId = Yii::$app->user->id;

    if ($this->request->isPost) {
    if ($model->load($this->request->post())) {
        // Set the user ID in the model
        $model->created_by = $createdByUserId;
        $model->personal = $personalId;

          if ($model->save()) {
            Yii::$app->session->setFlash('success', 'تمت عمليه الحفظ بنجاح');
            return $this->redirect(['create', 'personal' => $personalId = Yii::$app->request->get('personal')]);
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
     * Updates an existing PersonalStatus model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id رقم التسلسل
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        // $model = $this->findModel($id);

        // if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
        //     return $this->redirect(['view', 'id' => $model->id]);
        // }

        // return $this->render('update', [
        //     'model' => $model,
        // ]);
             // Find the model you want to update
             $model = PersonalStatus::findOne($id);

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
     * Deletes an existing PersonalStatus model.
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
     * Finds the PersonalStatus model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id رقم التسلسل
     * @return PersonalStatus the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = PersonalStatus::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
