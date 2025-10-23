<?php

namespace frontend\modules\app\controllers;


use backend\models\competition\ClientCompetitions;
use common\components\compilatition\Compilat;
use frontend\modules\app\ErrorHandlerApp;
use yii\web\Controller;

class CompetitionController extends DisputesController
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'add' => ['GET', 'POST'],
                    'price' => ['GET', 'POST'],
                ]
            ],
        ];
    }

    public function actionAdd()
    {
        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;


        $model = new ClientCompetitions(['scenario' => ClientCompetitions::SCENARIO_SAVE]);
        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);

        if ($model->load($params, '') && $model->validate()) {
            list($answer, $coins) = Compilat::saveClientAdd($model);

            if ($answer == ClientCompetitions::SUCESS){
                $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr,[], [
                    'coins' => $coins
                ]);
            }else{
                $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::generaleErrorStr, []);
            }

        }else {
            $errors = [];
            foreach ($model->errors as $key => $value) {
                array_push($errors, $value);
            }

            $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, $errors);
        }
    }

    public function actionPrice()
    {
        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $model = new ClientCompetitions();
        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);

        if ($model->load($params, '') )
        {
            $param_compilation= Compilat::getPrice($model);

            $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr,[],$param_compilation);

        }

    }

    public function actionCsv(){

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sample.csv"');
        $data = array(
            'aaa,bbb,ccc,dddd',
            '123,456,789',
            '"aaa","bbb"'
        );

        $fp = fopen('php://output', 'wb');
        foreach ( $data as $line ) {
            $val = explode(",", $line);
            var_dump();
            exit();
            fputcsv($fp, $val);
        }
        fclose($fp);
    }

}

