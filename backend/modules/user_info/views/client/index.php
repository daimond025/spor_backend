<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;
use \frontend\modules\app\models\ClientDisputes;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user_info\models\ClientSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Client Disputes');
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
            'attribute' => 'id',
            'label' => 'Client ID',
            'value' => function ($model, $key, $index, $widget) {
                return ($model->id);
            },
        ],
        [
            'attribute' => 'email',
            'label' => 'Email',
            'value' => function ($model, $key, $index, $widget) {
                return ($model->email);
            },
        ],
        [
            'attribute' => 'name',
            'label' => 'Name',
            'value' => function ($model, $key, $index, $widget) {
                return ($model->name);
            },
        ],
        [
            'attribute' => 'surname',
            'label' => 'Surname',
            'value' => function ($model, $key, $index, $widget) {
                return ($model->surname);
            },
        ],
        [
            'attribute' => 'avatar',
            'label' => 'Image',
            'format' => 'html',
            'value' => function ($model, $key, $index, $widget) {
                if (!empty($model->avatar)){
                    return Html::img($model->avatar,[
                        'alt' => 'User Avatar',
                        'width' => '55px',
//                        'height' => '30px'
                    ]);
                }else{
                    return Html::img(ClientDisputes::DEFAULT_AVATAR,[
                        'alt' => 'User Avatar',
                        'width' => '40px',
                    ]);
                }

            },
        ],
        // TODO cстатус
        [
            'attribute' => 'status',
            'label' => 'Status',
            'value' => function ($model, $key, $index, $widget) {
                return ClientDisputes::getStatusName($model->status);
            },
            'filter'=>[
                ClientDisputes::STATUS_ACTIVE=> Yii::t('app', 'Active' ),
                ClientDisputes::STATUS_DISABLE=> Yii::t('app', 'Inactive'),
            ]
        ],
        [
            'attribute' => 'coins',
            'label' => 'Coins',
            'value' => function ($model, $key, $index, $widget) {
                return ($model->coins);
            },
        ],
        [
            'attribute' => 'updated_at',
            'label' => 'update',
            'value' => function ($model, $key, $index, $widget) {
                return date("d-m-Y H:i:s", ($model->updated_at));
            },
        ],
        [
            'attribute' => 'created_at',
            'label' => 'create',
            'value' => function ($model, $key, $index, $widget) {
                return date("d-m-Y H:i:s", ($model->created_at));
            },
        ],

        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{view} {update} {delete}}',
            'buttons' => [
                'delete' => function ($url,$model) {
                    return Html::a('<span class="glyphicon glyphicon-remove-sign"></span>', $url,[
                         'title' => Yii::t('app', 'Disable'),
                         'data-method' => 'post'
                    ]);
                },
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
