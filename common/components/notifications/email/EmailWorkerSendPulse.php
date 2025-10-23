<?php
namespace common\components\notifications\email;

use Sendpulse\RestApi\ApiClient;
use Sendpulse\RestApi\Storage\FileStorage;

class EmailWorkerSendPulse
{
    public $email_worker = null;
    const API_USER_ID = '306b3973a6e645edee36d5aea46b6e56';
    const API_SECRET = '507497b2cb315bfec985a9420d099355';
    const name = 'stakeon.io';

    public function __construct()
    {
        $this->email_worker = new ApiClient(self::API_USER_ID, self::API_SECRET, new FileStorage());
    }

    public function sendEmail($html_email, $mail = null, $title = null){
        $email = array(
            "html" => $html_email,
            'subject' => !is_null($title) ? $title : self::name ,
            'from' => array(
                'name' => getenv('EMAIL_USER'),
                'email' => getenv('EMAIL_USER'),
            ),
            'to' => array(
                array(
                    'name' => $mail,
                    'email' =>  $mail,
                ),
            ),
        );
        return $this->email_worker->smtpSendMail($email);
    }
}