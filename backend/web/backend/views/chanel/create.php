<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Chanel */

$this->title = Yii::t('app', 'Create Chanel');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Chanels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chanel-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
