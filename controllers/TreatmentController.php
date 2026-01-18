<?php

namespace app\controllers;

use app\models\Treatment;
use app\models\TreatmentSearch;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Disability;
use yii;
use yii\helpers\Json;
use yii\web\Response;

/**
 * TreatmentController implements the CRUD actions for Treatment model.
 */
class TreatmentController extends Controller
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
     * Lists all Treatment models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TreatmentSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Treatment model.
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
     * Creates a new Treatment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Treatment();

        $personalId = Yii::$app->request->get('personal');
        $disabilityId = Yii::$app->request->get('disability');
       // $disability = Yii::$app->request->get('disability');
        $disability = Disability::find()
        ->where(['personal' => $personalId, 'id' => $disabilityId])
        ->one();
        // Get the currently logged-in user's ID
        
        $createdByUserId = Yii::$app->user->id;
        // $personalId = Yii::$app->request->get('personal');
        // $disability= Yii::$app->request->get('disability');

        if ($this->request->isPost) {
        if ($model->load($this->request->post())) {

            $model->created_by = $createdByUserId;
            $model->personal = $personalId;
            $model->disability =$disabilityId;

              if ($model->save()) {
                return $this->redirect(['create', 'personal' => $personalId = Yii::$app->request->get('personal'),
                'disability' =>$disabilityId = yii::$app->request->get('disability')]);
            }
        }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'disability' => $disability,
            'disabilityId' => $disabilityId,
            'personal' => $personalId,
        ]);
    }
    

    /**
     * Updates an existing Treatment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id رقم التسلسل
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        
          // Find the model you want to update
          $model = Treatment::findOne($id);

          $personalId = Yii::$app->request->get('personal');
          $disabilityId = Yii::$app->request->get('disability');
         // $disability = Yii::$app->request->get('disability');
          $disability = Disability::find()
          ->where(['personal' => $personalId, 'id' => $disabilityId])
          ->one();
          // Get the currently logged-in user's ID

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
              'disability' => $disability,
              'disabilityId' => $disabilityId,
              'personal' => $personalId,
          ]);
    }
    

    /**
     * Deletes an existing Treatment model.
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
     * Finds the Treatment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id رقم التسلسل
     * @return Treatment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Treatment::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    
// public function actionGetDisabilityDates($personalId, $disabilityId)
//     {
        
//          $sql = "SELECT * from disability
//         where personal = $personalId and id = $disabilityId  ";


//         $connection = Yii::$app->db;
//         $data = $connection->createCommand($sql);
//         $info = $data->queryAll();
     
//         foreach ($info as $value) {
//             $val = $value;

//     }
    
//         echo Json::encode($val);
    
//     }

}
