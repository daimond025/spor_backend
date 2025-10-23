<?php
namespace console\controllers;


use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientVoteDispute;

class StatusController extends \yii\console\Controller
{
    const LIMIT_VALUE = 100;

    public function actionStatus(){

        $active_disputs = \Yii::$app->disputes_item->executeCommand('keys', array('*'));

        if ((count($active_disputs) < self::LIMIT_VALUE) || ((int)getenv('BOT_RUN') == 1 )) {

            $str = 'Общее количество споров в системе - ' . count($active_disputs);
            \Yii::$app->bot->sendMessage(getenv('BOT_CHARID'), $str);
        }



    }

}