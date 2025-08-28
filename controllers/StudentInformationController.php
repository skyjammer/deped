<?php

namespace app\controllers;

use Yii;
use app\models\StudentInformation;
use app\models\StudentInformationSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use app\models\User;

/**
 * StudentInformationController implements the CRUD actions for StudentInformation model.
 */
class StudentInformationController extends Controller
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
     * Lists all StudentInformation models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new StudentInformationSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        /************
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
        ********************/
       
        $userExists = StudentInformation::find()
        
        ->where(['student_id' => Yii::$app->user->identity->id]) 
        ->exists();

        if ($userExists) 
        {

            //echo "<pre>";print_r(Yii::$app->user->identity->id);exit;
           $model = new StudentInformation();
           return $this->redirect(['view', 'student_id' => Yii::$app->user->identity->id]);
           // echo "<pre>";print_r(Yii::$app->user->identity->id);exit;
           // return $this->render('view', [
            
           // echo "<pre>";print_r($id);exit;

        //]);
       
        }
      
        else 
            {
                      
            // echo "<pre>";print_r("does not exist");exit;
            //echo "<pre>";print_r(Yii::$app->user->identity->id);exit;
              $model = new StudentInformation();

             if ($this->request->isPost) {
             //$year = Yii::$app->formatter->asDate($date, 'Y'); // Extracts the year
             // $studid=Yii::$app->user->identity->id;
             //$stud_id= $year +'-'+$studid;
            if ($model->load(Yii::$app->request->post())) 
            {
                $model->date_created = date('Y-m-d h:m:s');
                //$model->created_by = Yii::$app->user->identity->username;
                $model->user_id = Yii::$app->user->identity->id;
                $model->applicant_number =  Yii::$app->user->identity->username;
                $model->email_address =  Yii::$app->user->identity->email;
                $model->save();
                return $this->redirect(['view', 'student_id' => $model->student_id]);
            }
        } else {
         
           /************************* 
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'student_id' => $model->student_id]);
            }
        } else {
            ****************/
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }
    }

    /**
     * Displays a single StudentInformation model.
     * @param int $student_id Student ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($student_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($student_id),
        ]);
    }

    public function actionLocate()
    {
        return $this->render('locate');
    }

    /**
     * Creates a new StudentInformation model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new StudentInformation();

        if ($this->request->isPost) {
            //$year = Yii::$app->formatter->asDate($date, 'Y'); // Extracts the year
            $studid=Yii::$app->user->identity->id;
            //$stud_id= $year +'-'+$studid;
            if ($model->load(Yii::$app->request->post())) 
            {
                $model->date_created = date('Y-m-d h:m:s');
                //$model->created_by = Yii::$app->user->identity->username;
                $model->user_id = Yii::$app->user->identity->id;
                $model->applicant_number = $stud_id;
                $model->save();
                return $this->redirect(['view', 'student_id' => $model->student_id]);
            }
        } else {
         
           /************************* 
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'student_id' => $model->student_id]);
            }
        } else {
            ****************/
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing StudentInformation model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $student_id Student ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($student_id)
    {
        $model = $this->findModel($student_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'student_id' => $model->student_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing StudentInformation model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $student_id Student ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($student_id)
    {
        $this->findModel($student_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the StudentInformation model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $student_id Student ID
     * @return StudentInformation the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($student_id)
    {
        if (($model = StudentInformation::findOne(['student_id' => $student_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
