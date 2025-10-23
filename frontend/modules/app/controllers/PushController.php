<?php
namespace frontend\modules\app\controllers;


use backend\models\push\AndroidPush;
use backend\models\push\IosPush;

class PushController extends DisputesController
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'save' => ['GET', 'POST'],
                    'ios-save' => ['POST'],
                ]
            ],
        ];
    }

    public function actionSave()
    {

        $request = \Yii::$app->request;

        $token= ($request->isPost) ? $request->post('token') : $request->get('token');
        $device= ($request->isPost) ? $request->post('device', '') : $request->get('device','');
        $android= ($request->isPost) ? $request->post('android','') : $request->get('android','');
        if (is_null($token)){
            return 0;
        }
        try {
            $token_db = AndroidPush::find()->where(['token'=> $token])->one();
            if ($token_db){
                $token_db->token = $token;
                $token_db->device = $device;
                $token_db->android = $android;
            }else{
                $token_db = new  AndroidPush();
                $token_db->token = $token;
                $token_db->device = $device;
                $token_db->android = $android;
            }
            $token_db->save();

            return 1;
        }catch (\Exception $e){
            return  0;
        }
    }

    public function actionSaveAndroid()
    {

        $request = \Yii::$app->request;

        $token= ($request->isPost) ? $request->post('token') : $request->get('token');
        $device= ($request->isPost) ? $request->post('device', '') : $request->get('device','');
        $android= ($request->isPost) ? $request->post('android','') : $request->get('android','');
        if (is_null($token)){
            return 0;
        }
        try {
            $token_db = AndroidPush::find()->where(['token'=> $token])->one();
            if ($token_db){
                $token_db->token = $token;
                $token_db->device = $device;
                $token_db->android = $android;
            }else{
                $token_db = new  AndroidPush();
                $token_db->token = $token;
                $token_db->device = $device;
                $token_db->android = $android;
            }
            $token_db->save();

            return 1;
        }catch (\Exception $e){
            return  0;
        }
    }

    public function actionIosSave(){

        $request = \Yii::$app->request;
        $token= ($request->isPost) ? $request->post('token') : $request->get('token');
        $device= ($request->isPost) ? $request->post('device', '') : $request->get('device','');
        $ios= ($request->isPost) ? $request->post('ios','') : $request->get('ios','');

        if (is_null($token)){
            return 0;
        }
        try {
            $token_db = IosPush::find()->where(['token'=> $token])->one();
            if ($token_db){
                $token_db->token = $token;
                $token_db->device = $device;
                $token_db->ios = $ios;
            }else{
                $token_db = new  IosPush();
                $token_db->token = $token;
                $token_db->device = $device;
                $token_db->ios = $ios;
            }
            $token_db->save();

            return 1;
        }catch (\Exception $e){
            return  0;
        }
    }
}