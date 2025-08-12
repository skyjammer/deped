<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StudentInformation $model */


$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Student Informations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="student-information-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'student_id' => $model->student_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'student_id' => $model->student_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
           // 'student_id',
            'applicant_number',
           // 'user_id',
            'last_name',
            'first_name',
            'middle_name',
            'suffix',
            'date_of_birth',
            'gender',
            'civil_status',
            'citizenship',
            'religion',
            'contact_number',
            'email_address:email',
            'home_address:ntext',
            'barangay',
            'city_municipality',
            'province',
            'zip_code',
            'guardian_name',
            'guardian_contact',
            'emergency_contact_name',
            'emergency_contact_number',
            'date_created',
            'choice1',
            'choice2',
            'choice3',
            'Status',
        ],
    ]) ?>

</div>
