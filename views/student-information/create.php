<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StudentInformation $model */

$this->title = Yii::t('app', 'Create Student Information');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Student Informations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="student-information-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
