<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StudentInformation $model */

$this->title = Yii::t('app', 'Update Student Information: {name}', [
    'name' => $model->student_id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Student Informations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->student_id, 'url' => ['view', 'student_id' => $model->student_id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="student-information-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
