<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\UserGoogle */


$this->title = Yii::t('app', 'Client Competitions Edit');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Client Competitions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="user-google-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('__form', [
        'model' => $model,
    ]) ?>

</div>
