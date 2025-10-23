<?php

namespace common\components;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Status;
use backend\models\UserGoogle;
use backend\models\Video;
use frontend\modules\app\models\ClientDisputes;
use Google\Client;
use yii\base\Component;
use yii\base\Model;
use yii\console\Exception;
use yii\db\Query;

class ClientDusputeComponent extends Component
{
    const BAD_API_KEY = 400;

    public function __construct($config = [])
    {

        parent::__construct($config);
    }

    public function init()
    {
        parent::init();

    }

    public function addUserCoins()
    {
        print('Процесс обнолления монет' . '\n');
        /**
         * @type ClientDisputes
         */
        $clients = ClientDisputes::find()->where(['status' => ClientDisputes::STATUS_ACTIVE])->all();
        foreach ($clients as $client) {
            if ( $client->coins == 0){
                $client->coins += ClientDisputes::COIN_FOR_DAY;
                $client->save();
            }
        }
    }
}
