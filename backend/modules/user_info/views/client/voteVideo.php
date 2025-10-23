<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;
use frontend\modules\app\models\ClientVoteVideo;
use \frontend\modules\app\models\ClientVoteDispute;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user_info\models\ClientInstanseVote */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Client Vote Video');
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
                'attribute' => 'id',
                'label' => \Yii::t('app', 'ID Vote'),
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->id);
                },
            ],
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
            // TODO левое изоражение
            [
                'attribute' => 'videoLeftTitle',
                'label' => 'Video 1',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->videoLeft->title);
                },
            ],
            [
                'attribute' => 'videoLeftImage',
                'label' => 'Video image',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::img($model->videoLeft->image_default,[
                        'style' => 'width:100px;'
                    ]);
                },
            ],
            [
                'attribute' => 'count_left',
                'label' => 'Video 1 count',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count_left);
                },
            ],
            // TODO правое изоражение
            [
                'attribute' => 'videoRightTitle',
                'label' => 'Video 2',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->videoRight->title);
                },
            ],
            [
                'attribute' => 'videoRightImage',
                'label' => 'Video image',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::img($model->videoRight->image_default,[
                        'style' => 'width:100px;'
                    ]);
                },
            ],
            [
                'attribute' => 'videoRightCount',
                'label' => 'Video 1 count',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count_right);
                },
            ],
            // TODO НАЗВАНИЕ спора
            [
                'attribute' => 'VideoType',
                'label' => 'Type',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {

                    $video_target = null;
                    $video_target_title = null;
                    $video_compare = null;
                    $video_compare_title = null;
                    if ($model->video_target ==  $model->video_left){
                        $video_target = $model->video_left;
                        $video_target_title = $model->videoLeft->title;

                        $video_compare = $model->video_right;
                        $video_compare_title = $model->videoRight->title;

                    }elseif ($model->video_target ==  $model->video_right){
                        $video_target = $model->video_right;

                        $video_target_title = $model->videoRight->title;

                        $video_compare = $model->video_left;
                        $video_compare_title = $model->videoLeft->title;
                    }

                    $text = '';
                    if ($model->compare === ClientVoteVideo::TYPE_LESS){
                        $text = ClientVoteVideo::TRANSLATE_TYPE_LESS;
                    }else{
                        $text = ClientVoteVideo::TRANSLATE_TYPE_MORE;
                    }
                    $text_out = Yii::t('app', $text,[
                        'video_target' => $video_target_title,
                        'video_compare' => $video_compare_title,
                    ]);
                    return Html::tag('p', $text_out,[]);
                },
            ],
            [
                'attribute' => 'coins',
                'label' => 'Spent coin',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->coins);
                },
            ],
            [
                'attribute' => 'coins_win',
                'label' =>  \Yii::t('app', 'Wins coin'),
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->coins_win);
                },
            ],

            [
                'attribute' => 'status',
                'label' =>  \Yii::t('app', 'Status'),
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {

                    $text_out = '';
                    if ((int)$model->status ===  ClientVoteDispute::STATUS_WIN_TAKEN ||
                        (int)$model->status ===  ClientVoteDispute::STATUS_WIN ) {
                        $text_out = 'Выигр. забран';
                    }
                    elseif ((int)$model->status ===  ClientVoteDispute::STATUS_LOST_TAKEN ||
                        (int)$model->status ===  ClientVoteDispute::STATUS_LOSS ) {
                        $text_out = 'Проигр. забран';
                    }
                    return Html::tag('p', $text_out,[]);
                },
                'filter'=>[
                    ClientVoteDispute::STATUS_DEFAULT => "Активен",
                    ClientVoteDispute::STATUS_LOSS => "Проиг.",
                    ClientVoteDispute::STATUS_WIN => "Побед.",
                    ClientVoteDispute::STATUS_WIN_TAKEN => "Выигр. забран",
                    ClientVoteDispute::STATUS_LOST_TAKEN => "Проигр. забран",
                ],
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
