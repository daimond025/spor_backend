<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use backend\models\competition\ClientCompetitions;

/* @var $this yii\web\View */
/* @var $model \backend\models\competition\ClientCompetitions */

$this->title = Yii::t('app', 'Client Competitions Edit');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Client Competitions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;


$client = \frontend\modules\app\models\ClientDisputes::find()->where(['id' => $model->client_id])->one();
?>
<div class="user-google-view">

    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </p>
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
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'coins',
            [
                'label' => 'price',
                'value' => function ($model, $key) {
                    $text_out = '';
                    if ((int)$model->price_type ===  ClientCompetitions::PRIZE_NO ) {
                        $text_out =  ClientCompetitions::PRIZE_NO_STR;
                    }
                    elseif ((int)$model->price_type ===  ClientCompetitions::PRIZE_TYPE_1 ) {
                        $text_out = ClientCompetitions::PRIZE_TYPE_1_STR;
                    }
                    elseif ((int)$model->price_type ===  ClientCompetitions::PRIZE_TYPE_2) {
                        $text_out = ClientCompetitions::PRIZE_TYPE_2_STR;
                    }
                    return Html::encode($text_out);
                },
            ],
            [
                'label' => 'updated_at',
                'value' => function ($model, $key) {
                    return date("d-m-Y H:i:s", ($model->updated_at));
                },
            ],
            [
                'label' => 'created_at',
                'value' => function ($model, $key) {
                    return date("d-m-Y H:i:s", ($model->updated_at));
                },
            ],
        ],
    ]) ?>

</div>
