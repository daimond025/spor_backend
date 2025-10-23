<?php

use yii\helpers\Html;
//use yii\widgets\ActiveForm;
use kartik\form\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model backend\models\UserGoogle */
/* @var $form yii\widgets\ActiveForm */


?>

<div class="user-google-form">

    <?php $form = ActiveForm::begin([
        'id' => 'login-form-vertical',
        'type' => ActiveForm::TYPE_VERTICAL,
        'formConfig' => ['labelSpan' => 3, 'deviceSize' => ActiveForm::SIZE_SMALL]
    ]); ?>
    <div class="form-group">
    <?= $form->field($model, 'user', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'password', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'email_confirm', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'key')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->widget(Select2::classname(), [
        'data' => \backend\models\UserGoogle::STATUSES,

    ]); ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
