<?php

namespace common\components\notifications\email;

use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientVoteDispute;
use Sendpulse\RestApi\ApiClient;
use Sendpulse\RestApi\Storage\FileStorage;
use yii\base\Component;
use yii\helpers\Url;

class CustomMail extends Component
{
    /* @var EmailWorkerSendPulse */
    public $email_worker = null;

    const filer = [
        'test'
    ];

    public function init()
    {
        $this->email_worker = new EmailWorkerSendPulse();
    }

    /**
     * send email to register
     * @param ClientDisputes $client
     * @return mixed
     */
    public function emailRegister($client = null){
        if (!($client->email) || $this->filterNeedSent($client->email)){
            return false;
        }

        $unscribe = ClientDisputes::getUrlMissEmail($client);
        $email_html =   \Yii::$app->view->renderFile('@frontend/views/mailer/client_register.php', [
            'client' => $client,
            'logo' => ClientDisputes::DEFAULT_GATEWAY_PROD. '/photo/logo_medium.png',
            'unscribe_url' => $unscribe
        ]);

         return $this->email_worker->sendEmail($email_html, $client->email);

    }


    /**
     * send email to info
     * @param ClientDisputes $client
     * @return mixed
     */
    public function emailInfo($client = null){
        if (!($client->email) || $this->filterNeedSent($client->email)){
            return false;
        }
        $client_dispute_win = ClientVoteDispute::getClientDisputeByClietIDAndStatus($client->id, [ClientVoteDispute::STATUS_WIN]);
        $client_dispute_win = isset($client_dispute_win['completed']['win']) ? $client_dispute_win['completed']['win'] : [];

        $unscribe =  ClientDisputes::getUrlMissEmail($client);

        $emils =  \Yii::$app->view->renderFile('@frontend/views/mailer/client_dispute.php', [
            'client' => $client,
            'disputes' => $client_dispute_win,
            'logo' => ClientDisputes::DEFAULT_GATEWAY_PROD. '/photo/logo_medium.png',
            'unscribe_url' => $unscribe
        ]);

        return $this->email_worker->sendEmail($emils, $client->email);
    }

    /**
     * send password to recover password
     * @param ClientDisputes $client
     * @return mixed
     */
    public function emailRecoverPossword($client = null, $link){
        if (!($client->email) || $this->filterNeedSent($client->email)){
            return false;
        }

        $email_html =   \Yii::$app->view->renderFile('@frontend/views/mailer/client_recover_password.php', [
            'client' => $client,
            'logo' => ClientDisputes::DEFAULT_GATEWAY_PROD. '/photo/logo_medium.png',
            'link' => $link
        ]);

        return $this->email_worker->sendEmail($email_html, $client->email,'Восстановление пароля!');
    }

    /**
     * filter email send - test
     * @param string $mail
     * @return mixed
     */
    public function filterNeedSent($mail){
        $mail = strtolower($mail);

        $filt = false;
        foreach (self::filer as $search){

            $pos = strpos($mail, $search);
            if ($pos !== false){
                $filt = true; break;
            }
        }
        return $filt;

    }
}