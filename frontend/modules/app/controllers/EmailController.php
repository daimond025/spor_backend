<?php
namespace frontend\modules\app\controllers;


use common\components\notifications\email\CustomMail;
use frontend\modules\app\ErrorHandlerApp;

class EmailController extends DisputesController
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'forget-password' => ['GET', 'POST'],
                ]
            ],
        ];
    }

    public function actionForgetPassword()
    {

        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $request = \Yii::$app->request;
        $link = ($request->isPost) ? $request->post('link') : $request->get('link');


        if (!($client->email) || is_null($link)){
            $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, ['not have link']);
        }else{
            $email_service = \Yii::createObject(CustomMail::class, []);
            $email_service->emailRecoverPossword($client,$link );

            $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr,[],[]);
        }
    }
}
