<?php
return [
    'timeZone' => 'Europe/Moscow',
    'language' => 'ru',
    'sourceLanguage' => 'ru',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'modules' => [
        'user' => [
            'class' => 'dektrium\user\Module',
            'admins' => ['daimond025'],
            'enableConfirmation' => false,
            'enableRegistration' => false,
            'controllerMap' => [
                'security' => 'frontend\controllers\user\SecurityController',
                'registration' => 'frontend\controllers\user\RegistrationController'
            ],
            'modelMap' => [
                'User' => 'common\models\user\User',
            ],
            'mailer' => [
                'sender' => getenv('EMAIL_USER')
            ],
        ],
        'gridview' =>  [
            'class' => '\kartik\grid\Module',
        ],
    ],
    'components' => [
        'i18n' => [
            'translations' => [
                'app' => [
                    'class' => 'yii\i18n\DbMessageSource',
                    'forceTranslation'=>true,
                    'sourceLanguage' => 'en',
                ]
            ],
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['info', 'warning'],
                ],
                [
                    'class' => 'yii\log\DbTarget',
                    'levels' => ['error'],
                    'logVars' => []
                ],
            ],
        ],
        'youtube' => [
            'class' => 'common\components\Youtube',
        ],
        'ratingLeague' => [
            'class' => 'common\components\rating\RatingLeague',
        ],
        'clientComponent' => [
            'class' => 'common\components\ClientDusputeComponent',
        ],
    ],
];
