<?php

namespace app\controllers;

use app\models\Image;
use app\models\ImageSearch;
use Exception;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii;
use yii\web\UploadedFile;

/**
 * ImageController implements the CRUD actions for Image model.
 */
class ImageController extends Controller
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
     * Lists all Image models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ImageSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Image model.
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
     * Creates a new Image model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    // public function actionCreate()
    // {
    //     $model = new Image();

    //     // Get the currently logged-in user's ID
    //     $createdByUserId = Yii::$app->user->id;

    //     if ($this->request->isPost) {
    //     if ($model->load($this->request->post())) {
    //         // Set the user ID in the model
    //         $model->created_by = $createdByUserId;

    //           if ($model->save()) {
    //             return $this->redirect(['view', 'id' => $model->id]);
    //         }
    //     }
    //     } else {
    //         $model->loadDefaultValues();
    //     }

    //     return $this->render('create', [
    //         'model' => $model,
    //     ]);
    // }
    public function actionCreate($personal)
    {
        $model = new Image();

        if ($model->load(Yii::$app->request->post())) {

            // =========
            if (!is_dir("img/file/" . $model->id)) {
                mkdir("img/file/" . $model->id);
                $path = "img/file/" . $model->id;
            } else {
                $path = "img/file/" . $model->id;
            }
            try {
                Yii::$app->db->createCommand('DO 1')->execute();
            } catch (Exception $e) {
                Yii::$app->db->close();
                Yii::$app->db->open();
            }

            $model->file = UploadedFile::getInstances($model, 'file');
            foreach ($model->file as $file) {
                $model = new Image();
                $ext = substr(strrchr($file->name, '.'), 1);
                if ($ext != null) {   
                    $uniqid = uniqid();
                    $file->saveAs($path . '/' . $uniqid . '.' . $file->extension);
                    $model->path = $path . '/' . $uniqid . '.' . $file->extension;
                    //=================
                    $model->created_at     = date('Y-m-d H:i:s');
                    $model->created_by = Yii::$app->user->identity->id;
                    $model->personal = $personal;
                    $model->name = $file->name;
                    $model->save(false);
                }
            }
            return $this->redirect(['personal/view', 'id' => $personal]);
        } elseif (Yii::$app->request->isAjax) {
            return $this->renderAjax('_form', [
                'model' => $model,
            ]);
        } else {

            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Image model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
            // Find the model you want to update
            $model = Image::findOne($id);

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
     * Deletes an existing Image model.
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
     * Finds the Image model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Image the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Image::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
