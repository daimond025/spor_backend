<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;
use \frontend\modules\app\models\ClientDisputes;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user_info\models\ClientVoteHideSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Client Hide Dispute');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="setting-index">

    <?php Pjax::begin(); ?>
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
                'label' => 'client id',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->client_id);
                },
            ],
            [
                'attribute' => 'clientEmail',
                'label' => 'Email',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->client->email);
                },
            ],
            [
                'attribute' => 'clientName',
                'label' => 'Name',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->client->name);
                },
            ],
            [
                'attribute' => 'clientSurname',
                'label' => 'Surname',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->client->surname);
                },
            ],
            [
                'attribute' => 'disputeVideoTitle',
                'label' => 'Video',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->video->title);
                },
            ],
            [
                'attribute' => 'disputeVideo',
                'label' => 'Video image',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::img($model->video->image_default,[
                        'style' => 'width:100px;'
                    ]);
                },
            ],
            [
                'attribute' => 'count',
                'label' => Yii::t('app', 'Count Hide'),
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count);
                },
            ],
            [
                'attribute' => 'created_at',
                'label' => 'create',
                'value' => function ($model, $key, $index, $widget) {
                    return date("d-m-Y H:i:s", ($model->created_at));
                },
            ],

        ],
        'pjax' => true,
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

