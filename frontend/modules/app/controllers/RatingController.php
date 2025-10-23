<?php

namespace frontend\modules\app\controllers;

use frontend\modules\app\ErrorHandlerApp;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientVoteDispute;
use yii\db\Exception;
use yii\web\Controller;

class RatingController extends DisputesController
{

    // TODO OLD
    public function actionYesterdayOld(){
        exit();
        $client = $this->getClient();

//        // кто больше выиграл за прошлый день
        list($yesterday_begin, $yesterday_end) = $this->getYesterday();

        $RatingCoinsWinCount = ClientVoteDispute::getRatingCoinsWinCount($yesterday_begin,$yesterday_end );

        $RatingCoinsOneRate = ClientVoteDispute::getRatingCoinsOneRate($yesterday_begin,$yesterday_end );

        $RatingCoinsLostCount = ClientVoteDispute::getRatingCoinsLostCount($yesterday_begin,$yesterday_end );

        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
            'max_win' => $RatingCoinsWinCount,
            'max_win_one_rate' => $RatingCoinsOneRate,
            'max_lost' => $RatingCoinsLostCount,
        ]);

    }

    public function actionYesterday(){
        $client = $this->getClient();
        list($yesterday_begin, $yesterday_end) = $this->getYesterday();

        $rating_max_coint =  ClientDisputes::getRatingMaxCoins($client->email);

        $RatingCoinsWinCount = ClientVoteDispute::getRatingCoinsWinCount($yesterday_begin,$yesterday_end, $client->email );

        $RatingCoinsOneRate = ClientVoteDispute::getRatingCoinsOneRate($yesterday_begin,$yesterday_end, $client->email );

        $RatingCoinsLostCount = ClientVoteDispute::getRatingCoinsLostCount($yesterday_begin,$yesterday_end, $client->email );
        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
            'client' => $rating_max_coint,
            'max_win' => $RatingCoinsWinCount,
            'max_win_one_rate' => $RatingCoinsOneRate,
            'max_lost' => $RatingCoinsLostCount,
        ]);
    }


    // TODO OLD
    public function actionWeekOLD(){
        exit();
        $client = $this->getClient();

//        // кто больше выиграл за прошлый день
        list($week_begin, $week_end) = $this->getLastWeek();

        $RatingCoinsWinCount = ClientVoteDispute::getRatingCoinsWinCount($week_begin,$week_end );

        $RatingCoinsOneRate = ClientVoteDispute::getRatingCoinsOneRate($week_begin,$week_end );

        $RatingCoinsLostCount = ClientVoteDispute::getRatingCoinsLostCount($week_begin,$week_end );

        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
            'max_win' => $RatingCoinsWinCount,
            'max_win_one_rate' => $RatingCoinsOneRate,
            'max_lost' => $RatingCoinsLostCount,
        ]);

    }

    public function actionWeek(){
        $client = $this->getClient();

        // кто больше выиграл за прошлый день
        list($week_begin, $week_end) = $this->getLastWeek();
        $rating_max_coint =  ClientDisputes::getRatingMaxCoins($client->email);

        $RatingCoinsWinCount = ClientVoteDispute::getRatingCoinsWinCount($week_begin,$week_end, $client->email );

        $RatingCoinsOneRate = ClientVoteDispute::getRatingCoinsOneRate($week_begin,$week_end, $client->email );

        $RatingCoinsLostCount = ClientVoteDispute::getRatingCoinsLostCount($week_begin,$week_end, $client->email );


        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
            'client' => $rating_max_coint,
            'max_win' => $RatingCoinsWinCount,
            'max_win_one_rate' => $RatingCoinsOneRate,
            'max_lost' => $RatingCoinsLostCount,
        ]);

    }

    // получение писка по количеству монет
    public function actionClientCoins(){
        $client = $this->getClient();
        // получение списка по количесту монет
        $rating_max_coint =  ClientDisputes::getRatingMaxCoins($client->email);
        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
            'max_coint' => $rating_max_coint,
        ]);
    }

    // получение размаха времени по вчера
    public function getYesterday(){
        $yesterday_begin = strtotime('yesterday  00:00:00');
        $yesterday_end = strtotime('yesterday  23:59:59');
        return [$yesterday_begin, $yesterday_end];
    }

    // получение размаха времени по прошлой недели
    public function getLastWeek(){
        $start = strtotime("-7 day");
        $finish = time();
//        $start = strtotime('-2 weeks  monday 00:00:00');
//        $finish = strtotime('-1 weeks  sunday 23:59:59');

        return [$start, $finish];
    }

    function getDayWeekTimestamp(int $day): int
    {
        switch ($day) {
            case 1:
                return strtotime("monday this week");
                break;
            case 2:
                return strtotime("tuesday this week");
                break;
            case 3:
                return strtotime("wednesday this week");
                break;
            case 4:
                return strtotime("thursday this week");
                break;
            case 5:
                return strtotime("friday this week");
                break;
            case 6:
                return strtotime("saturday this week");
                break;
            case 0:
            case 7:
            default:
                return strtotime("sunday this week");
                break;
        }
    }
}
