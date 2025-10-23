<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\dispute\models\DisputeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Dispute');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="setting-index">

    <h1><?= Html::encode($this->title) ?></h1>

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
                'attribute' => 'dispute_id',
                'label' => 'Disputer ID',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->dispute_id);
                },
            ],
            [
                'attribute' => 'disputeVideoTitle',
                'label' => 'Название',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->videos->title);
                },
            ],
            [
                'attribute' => 'disputeVideoImage',
                'label' => 'Image',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::img($model->videos->image_default,[
//                        'style' => 'width:15px;'
                    ]);
                },
            ],
            // типы диспутов - на звание
            [
                'attribute' => 'disputeType',
                'label' => 'Type',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    $count_target = $model->count;

                    $type =  Yii::t('app', $model->types->name);

                    $minute = $model->duration / 60;
                    $text = $model->types->text;

                    $text = "Will there be more than {count} {type} in {minute} minute ?";
                    $text_out = Yii::t('app', $text,[
                        'count' => $count_target,
                        'type' => $type,
                        'minute' => $minute,
                        ]);
                    return Html::tag('p', $text_out,[]);
                },
            ],
            // TODO cстатус
            [
                'attribute' => 'disputeStatus',
                'label' => 'Status',
                'value' => function ($model, $key, $index, $widget) {
                    return $model->status->status_name;
                },
                'filter'=>[
                    \backend\models\Status::STATUS_CREATE=> "Создано",
                    \backend\models\Status::STATUS_ACTIVE=> "Активно",
                    \backend\models\Status::STATUS_VOTE_END=> "Голосование закончено",
                    \backend\models\Status::STATUS_CLOSED=> "Закрыто",
                ],

            ],
            // TODO целевые/исходные показатели /
            [
                'attribute' => 'count',
                'label' => 'Target value',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count);
                },
            ],
            [
                'attribute' => 'count_init',
                'label' => 'Seed value',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count_init);
                },
            ],
            [
                'attribute' => 'duration',
                'label' => 'Duration min.',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->duration / 60);
                },
                'filter'=>[
                    \backend\models\Dispute::mitute_10 => "10 мин.",
                    \backend\models\Dispute::mitute_20 => "20 мин.",
                    \backend\models\Dispute::mitute_30 => "30 мин.",
                    \backend\models\Dispute::mitute_40 => "40 мин.",
                    \backend\models\Dispute::mitute_50 => "50 мин.",
                    \backend\models\Dispute::mitute_60 => "60 мин.",
                ],
            ],

            // todo время
            [
                'attribute' => 'time_end_vote',
                'label' => 'Vote end',
                'value' => function ($model, $key, $index, $widget) {
                    return date("d-m-Y H:i:s", ($model->time_end_vote));
                },
            ],
            [
                'attribute' => 'time_end',
                'label' => 'Dispute End',
                'value' => function ($model, $key, $index, $widget) {
                    return date("d-m-Y H:i:s", ($model->time_end));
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