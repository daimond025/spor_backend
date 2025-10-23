<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\grid\GridView;
use \yii\helpers\ArrayHelper;
use \frontend\modules\app\models\ClientDisputes;

use backend\assets\RatingAsset;

use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\rating\RatingClientSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Client Rating');

RatingAsset::register($this);
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="list-toolbar-last">
    <?= Html::button(Yii::t('app', 'Update'), [
        'id' => 'list-refresh',
        'class' => 'btn btn-success',
    ]) ?>
</div>

<div class="setting-index" style="z-index: 5000">

<?php Pjax::begin([
        'id' => 'some_pjax_id',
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
                    return ArrayHelper::getValue($model, 'email');
                },
            ],
            [
                'attribute' => 'name',
                'label' => 'Name',
                'value' => function ($model, $key, $index, $widget) {
                    return ArrayHelper::getValue($model, 'name');
                },
            ],
            [
                'attribute' => 'surname',
                'label' => 'Surname',
                'value' => function ($model, $key, $index, $widget) {
                    return ArrayHelper::getValue($model, 'surname');
                },
            ],
            [
                'attribute' => 'count',
                'label' => Yii::t('app','Количество ставок'),
                'value' => function ($model, $key, $index, $widget) {
                    return ArrayHelper::getValue($model, 'count');
                },
            ],
            [
                'attribute' => 'value',
                'label' => Yii::t('app','Потраченные монеты'),
                'value' => function ($model, $key, $index, $widget) {
                    return ArrayHelper::getValue($model, 'value');
                },
            ],
            [
                'attribute' => 'value_win',
                'label' => Yii::t('app','Выигранные монеты'),
                'value' => function ($model, $key, $index, $widget) {
                    return ArrayHelper::getValue($model, 'value_win');
                },
            ],
            [
                'label' => Yii::t('app','Выбор времени ставок'),
                'attribute' => 'date',
                'filter' => DatePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'date_begin',
                    'attribute2' => 'date_end',
                    'type' => DatePicker::TYPE_RANGE ,
                    'separator' => '-',
                    'language' => getCode(),
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'dd.mm.yyyy',
                        'todayHighlight' => true,
                        'clearBtn' => true,
                    ]
                ]),
                'value' => function ($model) {
                    $datetime = new DateTime("@{$model['client_create']}");
                    $datetime->setTimezone(new DateTimeZone(Yii::$app->timeZone));
                    return $datetime->format('d.m.Y H:i');
                }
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

