<?php

namespace common\components\compilatition;

use backend\models\competition\ClientCompetitions;
use frontend\modules\app\ErrorHandlerApp;
use frontend\modules\app\models\ClientDisputes;

class Compilat
{
    public static function saveClientAdd(ClientCompetitions $model)
    {
        $compet_client= ClientCompetitions::find()->where([
            'client_id' => $model->client_id,
        ])->one();

        $client = ClientDisputes::find()
            ->where(['id' => $model->client_id])->one();
        try {
            $transaction = \Yii::$app->db->beginTransaction();


            if ($compet_client) {
                $compet_client->coins += $model->coins;
                $client->coins -= $model->coins;

                $compet_client->save();
                $client->save();
            } else {
                $compet_client = new ClientCompetitions();
                $compet_client->client_id = $model->client_id;
                $compet_client->coins = $model->coins;

                $client->coins -= $model->coins;

                $compet_client->save();
                $client->save();
            }
            $transaction->commit();
            return [ClientCompetitions::SUCESS,$client->coins  ];
        }catch (\Exception $e) {


            $transaction->rollBack();
            \Yii::error($e->getMessage());
            return [ClientCompetitions::ERROR, 0  ];
        }

    }

    public static function getPrice(ClientCompetitions $model){

        $compet_client= ClientCompetitions::find()->where([
            'client_id' => $model->client_id,
        ])->one();

        $price_id = -1;
        $price_name = '';
        $coins_competitions = -1;
        $coins= -1;
        if ($compet_client){
            $price_id = $compet_client->price_type;
            $coins_competitions = $compet_client->coins;

            if($price_id == ClientCompetitions::PRIZE_NO){
                $price_name = ClientCompetitions::PRIZE_NO_STR;
            }
            elseif ($price_id == ClientCompetitions::PRIZE_TYPE_1){
                $price_name = ClientCompetitions::PRIZE_TYPE_1_STR;
            }
            elseif ($price_id == ClientCompetitions::PRIZE_TYPE_2){
                $price_name = ClientCompetitions::PRIZE_TYPE_2_STR;
            }
        }

        $client = ClientDisputes::find()->where([
            'id' => $model->client_id,
        ])->one();

        if ($client){
            $coins = $client->coins;
        }

        return [
            'price_id' => $price_id,
            'price_name' => $price_name,
            'coins_competition' => $coins_competitions,
            'coins' => $coins,
        ];
    }
}
