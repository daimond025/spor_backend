<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use yii\widgets\Pjax;
use \backend\models\UserGoogle;


use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\UserGoogleSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'User Googles');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-google-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create User Google'), ['create'], ['class' => 'btn btn-success']) ?>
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

            'user',
            'password',
            'key',
            [
                'attribute'=>'status',
                'label'=>'Status',
                'filter'=>array(UserGoogle::STATUS_ACTIVE=> "Активно",
                    UserGoogle::STATUS_INACTIVE=>"Не активно"),
            ],
            [
                'attribute' => 'count',
                'label' => 'Count',
                'value' => function ($model, $key, $index, $widget) {
                    return ($model->count);
                },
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
