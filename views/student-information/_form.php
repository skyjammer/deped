<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

use kartik\date\DatePicker;


/** @var yii\web\View $this */
/** @var app\models\StudentInformation $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="student-information-form">

    <?php $form = ActiveForm::begin(); ?>

   <?= $form->field($model, 'applicant_number')->label('Application No.') ?>


    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'last_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'first_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'middle_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'suffix')->textInput(['maxlength' => true]) ?>

       
    <?= $form->field($model, 'date_of_birth')->widget(DatePicker::class, [
    'options' => ['placeholder' => 'Enter birth date...'],
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd'
        ]
    ]);?>


    
    <?= $form->field($model, 'gender')->dropDownList([ 'Male' => 'Male', 'Female' => 'Female',  ], ['prompt' => 'Select Gender']) ?>

    
    <?= $form->field($model, 'civil_status')->dropDownList([ 'Single' => 'Single', 'Married' => 'Married','Seperated' => 'Seperated','Widowed' => 'Widowed',  ], ['prompt' => 'Select Gender']) ?>

    <?= $form->field($model, 'citizenship')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'religion')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'contact_number')->textInput(['maxlength' => true]) ?>

    

    <?= $form->field($model, 'home_address')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'barangay')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'city_municipality')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'province')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'zip_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'guardian_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'guardian_contact')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'emergency_contact_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'emergency_contact_number')->textInput(['maxlength' => true]) ?>

    

    <?= $form->field($model, 'choice1')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'choice2')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'choice3')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'standing')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
