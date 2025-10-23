<?php

use backend\models\competition\ClientCompetitions;
use backend\models\competition\ClientCompetitionsSearch;
use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;
use \yii\helpers\ArrayHelper;
use \frontend\modules\app\models\ClientDisputes;

use backend\assets\RatingAsset;

use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel ClientCompetitionsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Client Competitions');


$this->params['breadcrumbs'][] = $this->title;
?>


<div class="setting-index" style="z-index: 5000">

    <?php Pjax::begin([
        'id' => 'competitions_id',
        'timeout' => false,
        'clientOptions' => ['method' => 'GET']
    ]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-striped table-bordered'
        ],
        'layout'=>"{sorter}\n{pager}\n{summary}\n{items}",
        'columns' => [
            [
                'attribute' => 'client_id',
                'label' => 'Client ID',
                'value' => function ($model, $key, $index, $widget) {
                    return ArrayHelper::getValue($model, 'client_id');
                },
            ],
            [
                'attribute' => 'email',
                'label' => 'Email',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::encode($model->client->email);
                },
            ],
            [
                'attribute' => 'name',
                'label' => 'Name',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::encode($model->client->name);
                },
            ],
            [
                'attribute' => 'surname',
                'label' => 'Surname',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::encode($model->client->name);
                },
            ],
            [
                'attribute' => 'coins',
                'label' => Yii::t('app','Coins'),
                'value' => function ($model, $key, $index, $widget) {
                    return Html::encode($model->coins);
                },
            ],
            // TODO призы
            [
                'attribute' => 'price_type',
                'label' => 'Price',
                'value' => function ($model, $key, $index, $widget) {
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
                'filter'=>[
                    ClientCompetitions::PRIZE_NO => ClientCompetitions::PRIZE_NO_STR,
                    ClientCompetitions::PRIZE_TYPE_1 => ClientCompetitions::PRIZE_TYPE_1_STR,
                    ClientCompetitions::PRIZE_TYPE_2 => ClientCompetitions::PRIZE_TYPE_2_STR,
                ],

            ],
            [
                'attribute' => 'updated_at',
                'value' => function ($model, $key, $index, $widget) {
                    return date("d-m-Y H:i:s", ($model->updated_at));
                },
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model, $key, $index, $widget) {
                    return date("d-m-Y H:i:s", ($model->created_at));
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => ' {update} ',
                'buttons' => [
                    'update' => function ($url,$model) {
                        return Html::a(
                            '<span class="glyphicon glyphicon-screenshot"></span>', $url);
                    },
                ],
//            'urlCreator' => function ($action, $model, $key, $index) {
//                if ($action === 'view') {
//                    $url ='index.php?r=client-login/lead-view&id='.$model->id;
//                    return $url;
//                }
//
//                if ($action === 'update') {
//                    $url ='index.php?r=client-login/lead-update&id='.$model->id;
//                    return $url;
//                }
//                if ($action === 'delete') {
//                    $url ='index.php?r=client-login/lead-delete&id='.$model->id;
//                    return $url;
//                }
//
//            }
            ],

        ],
//       'pjax' => true,
        'bordered' => false,
        'striped' => false,
        'condensed' => false,
        'responsive' => true,
        'hover' => true,
        'floatHeader' => false,
        'showPageSummary' => true,
        'panel' => [
            'type' => GridView::TYPE_INFO
        ],
    ]); ?>
    <?php Pjax::end(); ?>


</div>

