<?php
namespace common\components\disputeQueue;

use backend\models\Dispute;
use PhpAmqpLib\Exception\AMQPProtocolChannelException;
use Ramsey\Uuid\Uuid;
use yii\base\BaseObject;

class DisputeUpdateEvent extends BaseObject
{
    const DISPUTE_END= 'dispute_end';
    public $requestId ;
    public $command;
    public $disputeId;
    public $senderId;
    public $lastUpdateTime;
    public $lang;
    public $params;

    private $_repository;

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();
    }

    /**
     * @return string
     */
    private function generateUuid()
    {
        return Uuid::uuid4()->toString();
    }
    /**
     * @param array $data
     *
     * @return array
     */
    private function prepareData(array $data = [])
    {
        return [
            'uuid'             => $this->requestId === null ? $this->generateUuid() : $this->requestId,
            'type'             => 'dispute_event',
            'timestamp'        => time(),
            'sender_service'   => 'engine_service',
            'command'          => $this->command,
            'dispute_id'         => $this->disputeId,
            'mainKey'        => Dispute::main_key,
            'last_update_time' => time(),
            'lang'             => 'en',
            'params'           =>  isset($this->params) ? $this->params : [],
        ];
    }


    /**
     * Add event to rabbit queue
     *
     * @param array $data
     *
     * @return mixed
     * @throws AMQPProtocolChannelException
     */
    public function addEventToQueue(array $data)
    {
        $data = $this->prepareData($data);
        try {
            return \Yii::$app->amqp->send($data, 'dispute_' . $this->disputeId, '', false);
        } catch (AMQPProtocolChannelException $ex) {
            return true;
            throw new AMQPProtocolChannelException('Queue is not exists', 0, $ex);
        }
    }

    /**
     * Add order event for update.
     *
     * @param array $data
     *
     * @return string
     */
    public function addEvent( $data = [])
    {
        $this->addEventToQueue($data);
    }

}