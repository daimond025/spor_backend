<?php
namespace common\models\user;

use dektrium\user\helpers\Password;

use dektrium\user\models\Token;

use \common\models\user\Mailer;
use dektrium\user\models\User as BaseUser;
use yii\base\Component;

class User extends BaseUser
{
    public $mailer;

    public function __construct($config = [])
    {
        $this->mailer = \Yii::createObject(Mailer::className(), ['sender' => getenv('EMAIL_USER')]);
        $this->mailer->sender = getenv('EMAIL_USER');
        parent::__construct($config);
    }

    /**
     * This method is used to register new user account. If Module::enableConfirmation is set true, this method
     * will generate new confirmation token and use mailer to send it to the user.
     *
     * @return bool
     */
    public function register()
    {
        if ($this->getIsNewRecord() == false) {
            throw new \RuntimeException('Calling "' . __CLASS__ . '::' . __METHOD__ . '" on existing user');
        }

        $transaction = $this->getDb()->beginTransaction();

        try {
            $this->confirmed_at = $this->module->enableConfirmation ? null : time();
            $this->password     = $this->module->enableGeneratingPassword ? Password::generate(8) : $this->password;

            $this->trigger(self::BEFORE_REGISTER);
            if (!$this->save()) {
                $transaction->rollBack();
                return false;
            }

            if ($this->module->enableConfirmation) {
                /** @var Token $token */
                $token = \Yii::createObject(['class' => Token::className(), 'type' => Token::TYPE_CONFIRMATION]);
                $token->link('user', $this);
            }

//            $this->mailer->sendWelcomeMessage($this, isset($token) ? $token : null);
            $this->mailer->sendGeneratedPassword($this, $this->password);
            $this->trigger(self::AFTER_REGISTER);

            $transaction->commit();

            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            \Yii::warning($e->getMessage());
            throw $e;
        }
    }


}