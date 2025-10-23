<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use yii\widgets\Pjax;
//use kartik\widgets\;
use kartik\grid\GridView;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\ChanelSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Chanels';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chanel-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Chanel', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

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
//            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'channel_name',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->channel_name);
                },
            ],
            [
                'attribute' => 'channel_id',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->channel_id);
                },
            ],
            'subs',
            'video',
            'view',
            [
                'attribute' => 'playlist_id',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->playlist_id);
                },
            ],

            //'last_video',
            //'source',
            //'created_at',
            //'updated_at',

            [
                'attribute' => 'publish',
                'value' => function ($model, $key, $index, $widget) {
                    return date("d-m-Y H:i:s", ($model->publish));
                },
            ],
            [
                'attribute' => 'thumbnails_default',
                'format' => 'html',
                'value' => function($model){
                    return Html::img($model->thumbnails_default,[
                        'alt'=>'yii2 - картинка в gridview',
                        'style' => 'width:50px;'
                    ]);
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete} {link}',
                'buttons' => [
                    'update' => function ($url,$model) {
                        return Html::a(
                            '<span class="glyphicon glyphicon-screenshot"></span>',
                            $url);
                    },
                ],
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
