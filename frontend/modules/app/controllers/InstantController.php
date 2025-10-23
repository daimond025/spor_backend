<?php

namespace frontend\modules\app\controllers;

use backend\models\Chanel;
use backend\models\Video;
use backend\models\vote\ClientVoteCategory;
use common\components\instant\InstantCreate;
use frontend\modules\app\ErrorHandlerApp;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientInstantVideo;
use frontend\modules\app\models\ClientInterestDispute;
use frontend\modules\app\models\ClientVoteDispute;
use frontend\modules\app\models\ClientVoteVideo;
use yii\web\Controller;

class InstantController extends DisputesController
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'create' => ['GET', 'POST'],
                    'list' => ['GET', 'POST'],
                    'hide-dispute' => ['GET', 'POST'],
                ]
            ],
        ];
    }

    public function actionHideVideo()
    {
        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;


        $model = new ClientVoteVideo(['scenario' => ClientVoteVideo::SCENARIO_HIDE]);
        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);


        if ($model->load($params, '') && $model->validate()) {
            InstantCreate::saveVideosVote($client, $model, true );

            $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr,[], [
                'coins' => $client->coins
            ]);
        }else {
            $errors = [];
            foreach ($model->errors as $key => $value) {
                array_push($errors, $value);
            }

            $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, $errors);
        }
    }

    // голосование  - video_id_1 video_id_2 compare
    public function actionVoteVideo()
    {
        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $model = new ClientVoteVideo(['scenario' => ClientVoteVideo::SCENARIO_VOTE]);
        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);


        if ($model->load($params, '') && $model->validate()) {
            list($code, $message, $winParam) = $model->safelySave();

            if ($code == ErrorHandlerApp::successCode) {

                InstantCreate::saveVideosVote($client, $model);

                $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr,[], $winParam);
            } else {
                $this->JsonDate($code, $message);
            }

        }else {
            $errors = [];
            foreach ($model->errors as $key => $value) {
                array_push($errors, $value);
            }

            $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, $errors);
        }
    }


    // полученеи списка моментальных диспутов
    public function actionList(){
        $client = $this->getClient();

        // список уже показанных видео
        $hide_video = ClientInstantVideo::getClienHidetVideo($client->id);

        list($hide_video, $top_video_arr)  = InstantCreate::getTopVideos($hide_video);

        // список пары вопросов по типам каналов
        $video_arr= InstantCreate::getListInstance($client->id, $hide_video);

        // прпедобработка данных
        $video_show = InstantCreate::getLeftVideoView($top_video_arr, $video_arr);

        ClientVoteCategory::refreshClientCategory($client->id);
        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], $video_show);

    }
}
