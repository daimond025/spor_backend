<?php
namespace common\components;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Status;
use backend\models\UserGoogle;
use backend\models\Video;
use common\components\disputeQueue\DisputeUpdateEvent;
use Google\Client;
use yii\base\BaseObject;
use yii\base\Component;
use yii\base\Model;
use yii\console\Exception;
use yii\db\Query;

class ProcessDisputes extends BaseObject
{
    public function __construct($config = [])
    {

        parent::__construct($config);
    }


    // главная функция - генерация/удаление  спора
    public static function stopDisputes($dispute = [])
    {
        // изменяем данные + посылаем их команду
        $dispute['force_close'] = 1;
        $disputeId = $dispute['dispute_id'] ;
        $disputs_params = serialize($dispute);
        \Yii::$app->disputes_list->executeCommand('hset', [Dispute::main_key, $disputeId, $disputs_params]);

        $disputeEvent = new DisputeUpdateEvent([
            'command'   => DisputeUpdateEvent::DISPUTE_END,
            'disputeId'  => $disputeId,
            'params' => [
                'status' => Status::STATUS_CLOSED_FORSE
            ]
        ]);

        $disputeEvent->addEvent();
    }
}
