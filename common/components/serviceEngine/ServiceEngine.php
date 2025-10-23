<?php

namespace common\components\serviceEngine;


use backend\models\Dispute;
use Yii;
use yii\base\BaseObject;

/**
 * Class ServiceEngine
 * @package frontend\components\serviceEngine
 */
class ServiceEngine extends BaseObject
{

    const SHIFT_END_REASON = 'operator_service';
    const SHIFT_END_EVENT_SENDER_TYPE = 'user';
    const CONSUL_SERVICE_NAME = 'service_engine';

    const SUCCESS_RESULT = 1;


    public $energy_host;
    public $energy_port;

    public function __construct($config = [])
    {
        parent::__construct($config);

        $this->energy_host = Yii::$app->params['energy_host'];
        $this->energy_port = Yii::$app->params['energy_port'];
    }

    /**
     * Send order to service_engine
     * @param Dispute $dispute
     * @return bool
     * @throws \yii\base\InvalidConfigException
     */
    public function newDisputeAuto($dispute)
    {

        $params = [
            'dispute_id' => (string)$dispute->dispute_id,
            'main_key' => Dispute::main_key
        ];

        $response = $this->sendRequest('newdispute_auto', $params);

        return isset($response['result']) && $response['result'] == self::SUCCESS_RESULT;
    }


    /**
     * Send request
     * @param $method
     * @param $params
     * @return bool|mixed
     * @throws \yii\base\InvalidConfigException
     */
    private function sendRequest($method, $params)
    {
        if (is_array($params)) {
            $params = http_build_query($params);
        }
        $url = $this->getUrl($method) . "?" . $params;
        if (!$url) {
            return false;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencode',
        ]);
        $result = curl_exec($ch);
        $errorCode = curl_errno($ch);
        curl_close($ch);

        return ($errorCode == CURLE_OK) ? json_decode($result, true) : false;
    }


    /**
     * Get url of taxi-service-api route-analyzer method
     *
     * @param string $method
     *
     * @return string
     */
    private function getUrl($method)
    {
        return "{$this->energy_host}:{$this->energy_port}/{$method}";
    }
}
