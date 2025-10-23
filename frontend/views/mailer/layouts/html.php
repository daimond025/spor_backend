<?php
use yii\helpers\Html;



/* @var $this \yii\web\View view component instance */
/* @var $message \yii\mail\MessageInterface the message being composed */
/* @var $content string main view render result */
?>
<?php $this->beginPage() ?>
    <html>

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=<?= Yii::$app->charset?>"/>
        <title>Stakeon/</title>

    </head>

    <body      style="margin: 0; padding: 0; -webkit-text-size-adjust: 100%;color: #000000;
               background: linear-gradient(top, rgb(150,69,220) 0%, rgb(123,44,191) 100%);" />
    <?php $this->beginBody() ?>
    <?= $content ?>
    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>