<?php

namespace common\components\disputeQueue;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Wire\AMQPTable;
use yii\base\BaseObject;
use yii\base\Exception;
use yii\helpers\Json;


/**
 * Class Amqp
 * @package app\components
 */
class Amqp extends BaseObject
{
    /**
     * @var AMQPStreamConnection
     */
    protected $ampqConnection;

    /**
     * @var AMQPChannel[]
     */
    protected $channels = [];

    /**
     * @var string
     */
    public $host = '127.0.0.1';
    /**
     * @var integer
     */
    public $port = 5672;
    /**
     * @var string
     */
    public $user = 'guest';
    /**
     * @var string
     */
    public $password = 'guest';

    /**
     * @var string
     */
    public $vhost = '/';

    /**
     * @inheritdoc
     */
    public function init()
    {

        parent::init();
        $this->ampqConnection = new AMQPStreamConnection(
            $this->host,
            $this->port,
            $this->user,
            $this->password,
            $this->vhost
        );
    }

    /**
     * Returns AMQP connection.
     *
     * @return AMQPStreamConnection
     */
    public function getConnection()
    {
        return $this->ampqConnection;
    }

    /**
     * Returns AMQP connection.
     *
     * @param string $channel_id
     *
     * @return AMQPChannel
     */
    public function getChannel($channel_id = null)
    {
        $index = $channel_id ?: 'default';
        if (!array_key_exists($index, $this->channels)) {
            $this->channels[$index] = $this->connection->channel($channel_id);
        }

        return $this->channels[$index];
    }

    /**
     * Returns prepaired AMQP message.
     *
     * @param string|array|object $message
     * @param array               $properties
     *
     * @return AMQPMessage
     * @throws Exception If message is empty.
     */
    protected function prepareMessage($message, $properties = null)
    {
        if (empty($message)) {
            throw new Exception('AMQP message can not be empty');
        }
        if (is_array($message) || is_object($message)) {
            $message = Json::encode($message);
        }

        return new AMQPMessage($message, $properties);
    }

    /**
     * Sends message to the exchange.
     *
     * @param string|array $message
     * @param string       $routing_key
     * @param string       $exchange
     * @param bool         $createQueueIfNotExists
     */
    public function send($message, $routing_key, $exchange = '', $createQueueIfNotExists = true)
    {
        $message = $this->prepareMessage($message, ['delivery_mode' => 2]);
//        $channel = $this->getChannel();
        $channel = $this->connection->channel();


        $passive = !$createQueueIfNotExists;
        $channel->queue_declare($routing_key, $passive, true, false, false);

//    new AMQPTable(array("x-expires"  => 30000 ))
        $channel->basic_publish($message, $exchange, $routing_key);
//        $channel->close();
    }

    public function __destruct()
    {
//        $this->connection->close();
        // TODO: Implement __destruct() method.
    }
}