<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;
use \frontend\modules\app\models\ClientDisputes;
use \frontend\modules\app\models\ClientVoteDispute;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user_info\models\ClientVoteSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Client Vote');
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
                'attribute' => 'dispute_id',
                'label' => \Yii::t('app', 'ID Dispute'),
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->dispute_id);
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
                    return ($model->videos->title);
                },
            ],
            [
                'attribute' => 'disputeVideo',
                'label' => 'Video image',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    return Html::img($model->videos->image_default,[
                        'style' => 'width:100px;'
                    ]);
                },
            ],
            [
                'attribute' => 'disputeType',
                'label' => 'Type',
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    $count_target = $model->count_goal;
                    $type =  Yii::t('app', $model->types->name);

                    $minute = $model->duration / 60;
                    $text = '';
                    if ($model->compare === ClientVoteDispute::TYPE_LESS){
                        $text = ClientVoteDispute::TRANSLATE_TYPE_LESS;
                    }else{
                        $text = ClientVoteDispute::TRANSLATE_TYPE_MORE;
                    }
                    $text_out = Yii::t('app', $text,[
                        'count' => $count_target,
                        'type' => $type,
                        'minute' => $minute,
                    ]);
                    return Html::tag('p', $text_out,[]);
                },
            ],
            [
                'attribute' => 'count_init',
                'label' => \Yii::t('app', 'Init'),
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count_init);
                },
            ],
            [
                'attribute' => 'count_goal',
                'label' => \Yii::t('app', 'Goal'),
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count_goal);
                },
            ],
            [
                'attribute' => 'count_now',
                'label' => \Yii::t('app', 'End'),
                'value' => function ($model, $key, $index, $widget) {
                    if (is_null($model->count_now)){
                        return 0;
                    }else{
                        return ($model->count_now);
                    }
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
                'attribute' => 'rate_win',
                'label' =>  \Yii::t('app', 'Coef'),
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->rate_win);
                },
            ],

            [
                'attribute' => 'status',
                'label' =>  \Yii::t('app', 'Status client'),
                'format' => 'html',
                'value' => function ($model, $key, $index, $widget) {
                    $text_out = '';
                    if ((int)$model->status ===  ClientVoteDispute::STATUS_DEFAULT ) {
                        $text_out = 'Активен';
                    }
                    elseif ((int)$model->status ===  ClientVoteDispute::STATUS_LOSS ) {
                        $text_out = 'Проиг.';
                    }
                    elseif ((int)$model->status ===  ClientVoteDispute::STATUS_WIN ) {
                        $text_out = 'Побед.';
                    }
                    elseif ((int)$model->status ===  ClientVoteDispute::STATUS_WIN_TAKEN ) {
                        $text_out = 'Выигр. забран';
                    }
                    elseif ((int)$model->status ===  ClientVoteDispute::STATUS_LOST_TAKEN ) {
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