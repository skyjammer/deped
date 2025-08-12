<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\OptionValue $model */

$this->title = Yii::t('app', 'Create Option Value');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Option Values'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="option-value-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
