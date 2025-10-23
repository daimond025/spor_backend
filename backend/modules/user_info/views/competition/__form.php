<?php

use backend\models\competition\ClientCompetitions;
use yii\helpers\Html;
//use yii\widgets\ActiveForm;
use kartik\form\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model ClientCompetitions */
/* @var $form yii\widgets\ActiveForm */

$client = \frontend\modules\app\models\ClientDisputes::find()->where(['id' => $model->client_id])->one();

?>

<div class="user-google-form">

    <?php $form = ActiveForm::begin([
        'id' => 'login-form-vertical',
        'type' => ActiveForm::TYPE_VERTICAL,
        'formConfig' => ['labelSpan' => 3, 'deviceSize' => ActiveForm::SIZE_SMALL]
    ]); ?>
    <div class="form-group">
        <div class="form-group highlight-addon field-clientdisputes-email required">
            <label class="form-label has-star" for="clientdisputes-email">Email</label>
            <input type="text" id="clientdisputes-email" class="form-control"  value="<?=$client->email; ?>" disabled="" maxlength="255" aria-required="true">
        </div>

        <div class="form-group highlight-addon field-clientdisputes-email required">
            <label class="form-label has-star" for="clientdisputes-email">Name</label>
            <input type="text" id="clientdisputes-email" class="form-control"  value="<?=$client->name; ?>" disabled="" maxlength="255" aria-required="true">
        </div>
        <div class="form-group highlight-addon field-clientdisputes-email required">
            <label class="form-label has-star" for="clientdisputes-email">Surname</label>
            <input type="text" id="clientdisputes-email" class="form-control"  value="<?=$client->surname; ?>" disabled="" maxlength="255" aria-required="true">
        </div>
        <?= $form->field($model, 'coins', ['deviceSize' => ActiveForm::SIZE_SMALL])->textInput(['type' => 'number']) ?>

        <?= $form->field($model, 'price_type')->widget(Select2::classname(), [
            'data' => ClientCompetitions::PRICE,

        ]); ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
