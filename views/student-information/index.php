<?php

use app\models\StudentInformation;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

use yii\widgets\GoogleMapWidget;

/** @var yii\web\View $this */
/** @var app\models\StudentInformationSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Student Informations');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="student-information-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Student Information'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'student_id',
            'applicant_number',
            'user_id',
            'last_name',
            'first_name',
            //'middle_name',
            //'suffix',
            //'date_of_birth',
            //'gender',
            //'civil_status',
            //'citizenship',
            //'religion',
            //'contact_number',
            //'email_address:email',
            //'home_address:ntext',
            //'barangay',
            //'city_municipality',
            //'province',
            //'zip_code',
            //'guardian_name',
            //'guardian_contact',
            //'emergency_contact_name',
            //'emergency_contact_number',
            //'date_created',
            //'choice1',
            //'choice2',
            //'choice3',
            //'standing',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, StudentInformation $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'student_id' => $model->student_id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
