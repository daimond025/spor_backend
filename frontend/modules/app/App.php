<?php

namespace frontend\modules\app;

use yii\web\ErrorHandler;
use \frontend\modules\app\ErrorHandlerApp;

use yii\base\Module as BaseModule;
/**
 * setting module definition class
 */
class App extends BaseModule
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'frontend\modules\app\controllers';

//    public $urlRules = [
//        '<id:\d+>'                               => 'profile/show',
//        '<action:(login|logout|auth)>'           => 'security/<action>',
//        '<action:(register|resend)>'             => 'registration/<action>',
//        'confirm/<id:\d+>/<code:[A-Za-z0-9_-]+>' => 'registration/confirm',
//        'forgot'                                 => 'recovery/request',
//        'recover/<id:\d+>/<code:[A-Za-z0-9_-]+>' => 'recovery/reset',
//        'settings/<action:\w+>'                  => 'settings/<action>',
//
//        'user/<action:\w+>'                  => 'user/<action>'
//    ];

    public function beforeAction($action)
    {
        parent::init();
        \Yii::configure($this, [
            'components' => [
                'errorHandler' => [
                    'class' => ErrorHandlerApp::className()
                ]
            ],
        ]);

        /** @var ErrorHandler $handler */
        $handler = $this->get('errorHandler');
        \Yii::$app->set('errorHandler', $handler);
        $handler->register();


        \Yii::$app->language = 'ru';

        return parent::beforeAction($action);
    }
    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

    }
}
