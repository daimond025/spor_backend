<?php

namespace common\components\user;

use frontend\modules\app\models\ClientDisputes;
use yii\helpers\ArrayHelper;

class UserMagicLink
{
    const url = 'https://stakeon.online/api/1.1/wf/send-magiclink';
    const success = 'success';

    public function __construct()
    {

    }

    public static function sendForUserLink()
    {
        $clients = ClientDisputes::find()
            ->andWhere(['not like', 'email', '%@test.test', false])
            ->all();

        foreach ($clients as $client) {
            self::request($client->email);
        }
    }

    public static function request($email = '')
    {
        try {
            $headers = ['Content-Type: application/json'];

            $post_data = [ // поля нашего запроса
                'user' => $email
            ];

            $data_json = json_encode($post_data);

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_VERBOSE, 0);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($curl, CURLOPT_URL, self::url);
            curl_setopt($curl, CURLOPT_POST, true);

            $result = curl_exec($curl);
            $result = \GuzzleHttp\json_decode($result);

            $result = ArrayHelper::getValue((array)$result, 'status');

            return $result == self::success;
        } catch (\Exception $e) {
            return false;

        }
    }
}
