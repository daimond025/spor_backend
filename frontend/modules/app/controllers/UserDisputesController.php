<?php

namespace frontend\modules\app\controllers;

use common\components\exception\UserException;
use frontend\modules\app\ErrorHandlerApp;
use frontend\modules\app\models\ClientDisputes;
use yii\db\Exception;
use yii\helpers\Json;
use yii\rest\ActiveController;
use yii\web\Controller;

class UserDisputesController extends Controller
{
    public $enableCsrfValidation = false;
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'create'  => ['GET','POST'],
                    'coins-add'  => ['GET','POST'],
                    'сlient-balance'  => ['GET','POST']
                ],
            ],
        ];
    }
    public $controllerNamespace = 'frontend\modules\app\controllers';

    /**
     * Displays homepage.
     *
     * @return Json
     */
    public function actionIndex()
    {
        var_dump(33333312);
        exit();

//        return $this->render('index');
    }
    /**
     * add link user
     *
     * @return Json
     */
    public function actionUserLink()
    {
        $client = $this->getClient();
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $request = \Yii::$app->request;
            $link = ($request->isPost) ? $request->post('link') : $request->get('link');


            if (is_string($link) && (strlen($link) > 0)){
                $client->link = $link;

                if($client->save()){
                    $transaction->commit();

                    $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
                        'coins' => $client->coins
                    ]);
                }else{
                    $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::keysErrorStr, [], []);
                }

            }else{
                $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::keysErrorStr, []);
            }
        } catch (UserException $e) {
            $transaction->rollBack();
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr];
        }
    }


    /**
     * create Users
     *
     * @return Json
     */
    public function actionCreate()
    {
        try {
            $model = new ClientDisputes();
            $params = \Yii::$app->request->getBodyParams();

//            if (empty($params)) {
//                $params = Json::decode(\Yii::$app->request->getRawBody(), true);
//            }

            if ($model->load($params, '') && $model->validate() && $model->save(false)) {
                $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, []);

            } else {
                $errors = [];
                foreach ($model->errors as $key => $value) {
                    array_push($errors, $value);
                }

                $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, $errors);
            }
        } catch (\Exception $e) {
            \Yii::error($e->getMessage(), $category = 'Invalid key');
            var_dump($e->getMessage());
            exit();
        }
    }


    /**
     * add coins
     *
     * @return Json
     */
    public function actionCoinsAdd()
    {
        $client = $this->getClient();
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $request = \Yii::$app->request;
            $coins = ($request->isPost) ? (int)$request->post('coins') : (int)$request->get('coins');

            if (is_int($coins) && ($coins > 0)){
                $client->coins += $coins;

                if($client->save()){
                    $transaction->commit();

                    $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
                        'coins' => $client->coins
                    ]);
                }else{
                    $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::keysErrorStr, [], []);
                }

            }else{
                $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::keysErrorStr, []);
            }
        } catch (UserException $e) {
            $transaction->rollBack();
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr];
        }
    }

    /**
     * get client BALANCE
     *
     * @return Json
     */
    public function actionClientBalance()
    {
        $client = $this->getClient();
        try {
            $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
                'coins' => $client->coins
            ]);
        } catch (UserException $e) {
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr];
        }
    }

    /**
     **
     *
     * @return  ClientDisputes
     * */
    public function getClient()
    {
        $request = \Yii::$app->request;
        $mail = ($request->isPost) ? $request->post('email') : $request->get('email');
        if (!isset($mail)) {
            throw  new UserException(ErrorHandlerApp::requestEmailStr, ErrorHandlerApp::requestEmail);
        }
        $client = ClientDisputes::findOne([
            'email' => $mail
        ]);
        if (!$client) {
            throw  new UserException(ErrorHandlerApp::notFindClientStr, ErrorHandlerApp::notFindClient);
        }

        return $client;
    }

    public function JsonDate($code, $message, $errors = [], $data_ = []){



        $data['code'] = $code;
        $data['message'] = $message;
        $data['errors'] = $errors;
        $data['data'] = $data_;
        $this->asJson($data);
    }
}
