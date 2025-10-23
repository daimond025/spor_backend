<?php
namespace backend\assets;

use yii\web\AssetBundle;

/**
 *
 */
class RatingAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/rating-grid.css',
    ];
    public $js = [
        'js/rating-grid.js',
    ];
    public $depends = [
        'kartik\base\WidgetAsset',
        'kartik\date\DatePickerAsset',
        'yii\grid\GridViewAsset',
        'yii\widgets\PjaxAsset',
        'frontend\assets\AppAsset',
    ];
}
