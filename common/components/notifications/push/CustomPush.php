<?php

namespace common\components\notifications\push;

use frontend\modules\app\models\ClientDisputes;
use yii\helpers\ArrayHelper;

class CustomPush
{
    public $url = null;
    public $api_key= null;

    public function __construct()
    {
        $this->url = getenv('PUSH_API_URL');
        $this->api_key = getenv('PUSH_API_KEY');
    }

    /**
     * send push to client
     * @param ClientDisputes $client
     */
    public function sendPush($client)
    {
        if (!$client->token_push){
            return false;
        }
        $YOUR_TOKEN_ID = $client->token_push;
        $request_body = [
            'to' => $YOUR_TOKEN_ID,
            'notification' => [
                'title' => 'stakeon.io',
                'body' => 'Учавствуй в игре, получи призы!',
                'icon' => 'https://frontend.stakeon.io/photo/logo_medium.png',
                'click_action' => 'https://stakeon.io/',
            ],
            "webpush" => [
                "fcm_options" => [
                    "link" => "https://stakeon.io"
                ]
            ]
        ];
        $fields = json_encode($request_body);

        $request_headers = [
            'Content-Type: application/json',
            'Authorization: key=' . $this->api_key,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        curl_close($ch);

        $this->check_answer($client, $response);
    }

    /**
     * check answer - unset invalid token
     * @param ClientDisputes $client
     * @param string $response
     * @throws \yii\db\Exception
     */
    public function check_answer($client, $response)
    {
        $answer = (array)json_decode($response);
        if (is_array($answer)) {
            $success = ArrayHelper::getValue($answer, 'success', -1);
            $failure = ArrayHelper::getValue($answer, 'failure', -1);

            if ($failure === 1) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    $client->token_push = '';
                    $client->save();
                } catch (\Error $e) {
                    $transaction->rollBack();
                }
                $transaction->commit();
            }
        }
    }

}