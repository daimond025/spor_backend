<?php
namespace console\controllers;


use backend\models\push\AndroidPush;
use common\components\notifications\email\CustomMail;
use common\components\notifications\push\AndroidPushService;
use common\components\notifications\push\CustomPush;
use common\components\user\UserMagicLink;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientVoteDispute;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\queue\PushEvent;

class EmailController extends \yii\console\Controller
{

    public function actionPushInfo(){

        // обновление линков пользователей
        UserMagicLink::sendForUserLink();

//         TODO для клиентов WEB
        $clients  = ClientDisputes::find()
            ->where(['not',['token_push'=>null]])
            ->andWhere(['<>','token_push', ''])
            ->all();

        $email_service = \Yii::createObject(CustomPush::class, []);
        foreach($clients as $client){
            $email_service->sendPush($client);
        }

//        TODO для клиентов ANDROID
        $clients_android  = AndroidPush::find()
            ->where(['not',['token'=>null]])
            ->andWhere(['<>','token', ''])
            ->all();

        $email_service = \Yii::createObject(AndroidPushService::class, []);
        foreach($clients_android as $client){
            $email_service->sendPush($client);
        }
    }
    /**
     * php yii dispute/analis -d=1414
     * */
    public function actionClientInfoEmail(){

        $clients = ClientDisputes::find()
            ->where(['status' =>ClientDisputes::STATUS_ACTIVE ])
            ->andWhere(['name' =>ClientDisputes::EMAIL_PERMISSION ])
            ->andWhere(['send_email' =>ClientDisputes::STATUS_EMAIL_ACTIVE ])
            ->andWhere(['not like', 'email', '%@test.test', false])
            ->all();

        $email_service = \Yii::createObject(CustomMail::class, []);
        foreach ($clients as $client) {
            $email_service->emailInfo($client);
        }

    }
}