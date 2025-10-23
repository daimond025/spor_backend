<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\VideoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Video';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chanel-index">

    <h1><?= Html::encode($this->title) ?></h1>


    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-striped table-bordered'
        ],
        'layout'=>"{sorter}\n{pager}\n{summary}\n{items}",
        'columns' => [
            [
                'attribute' => 'chanelName',
                'label' => 'Chanel Name',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->channel->channel_name);
                },
            ],
//            'channel.channel_name',
            [
                'attribute' => 'video',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->video);
                },
            ],
            [
                'attribute' => 'title',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->title);
                },
            ],
            [
                'attribute' => 'comment',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->comment);
                },
            ],
            [
                'attribute' => 'view',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->view);
                },
            ],
            [
                'attribute' => 'like',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->like);
                },
            ],
            [
                'attribute' => 'dislike',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->dislike);
                },
            ],

            [
                'attribute' => 'publish_at',
                'value' => function ($model, $key, $index, $widget) {
                    return date("d-m-Y H:i:s", ($model->publish_at));
                },
            ],
            [
                'attribute' => 'image_medium',
                'format' => 'html',
                'value' => function($model){
                    return Html::img($model->image_medium,[
                        'alt'=>'yii2 - картинка в gridview',
//                        'style' => 'width:15px;'
                    ]);
                },
            ]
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
