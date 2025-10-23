<?php

use frontend\modules\app\models\ClientDisputes;
use yii\helpers\Html;
//use yii\widgets\ActiveForm;
use kartik\form\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model \frontend\modules\app\models\ClientDisputes */
/* @var $form yii\widgets\ActiveForm */

$avatar = $model->avatar;
if (!$avatar){
    $avatar = ClientDisputes::DEFAULT_AVATAR;
}

?>

<div class="user-google-form">

    <?php $form = ActiveForm::begin([
        'id' => 'login-form-vertical',
        'method' => 'post',
        'type' => ActiveForm::TYPE_VERTICAL,
        'formConfig' => [
            'labelSpan' => 3,
            'deviceSize' => ActiveForm::SIZE_SMALL
        ]
    ]); ?>
    <div class="form-group">
        <?= $form->field($model, 'email', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['maxlength' => true, 'disabled' => true]) ?>
        <?= $form->field($model, 'name', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'surname', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'coins', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['maxlength' => true]) ?>

        <?= Html::img($avatar) ?>

        <?= $form->field($model, 'status')->widget(Select2::classname(), [
            'data' => ClientDisputes::STATUSES,

        ]); ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
