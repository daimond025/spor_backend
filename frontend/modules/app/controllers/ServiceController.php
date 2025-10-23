<?php
namespace frontend\modules\app\controllers;

use frontend\modules\app\models\ClientDisputes;
use yii\web\Controller;

class ServiceController extends Controller
{
    public $enableCsrfValidation = false;

    //    SAVE PUSH TOKEN
    public function actionToken()
    {
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Origin: *');

        $request = \Yii::$app->request;
        $mail = ($request->isPost) ? $request->post('email') : $request->get('email');
        $token = ($request->isPost) ? $request->post('token') : $request->get('token');

        $client = ClientDisputes::findOne([
            'email' => $mail
        ]);
        if ($client && $token ){
            $client->token_push = $token;
            $client->save();
        }
        echo 1;

    }
}
