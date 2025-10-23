<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/params.php'
);
return [
    'id' => 'app-backend',
    'name' => 'SPOR',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [
        'translate-manager' => [
            'class' => 'wokster\translationmanager\TranslationManager',
            'languages' => ['en','ru','fr'],
        ],
        'setting' => [
            'class' => 'backend\modules\setting\Setting',
        ],
        'dispute' => [
            'class' => 'backend\modules\dispute\Dispute',
        ],
        'user_info' => [
            'class' => 'backend\modules\user_info\UserInfo',
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'as backend' => 'dektrium\user\filters\BackendFilter',
            'identityCookie' => [
                'name'     => '_backendIdentity',
                'path'     => '/',
                'httpOnly' => true,
            ],
        ],
        'session' => [
            'name' => 'BACKENDSESSID',
            'cookieParams' => [
                'httpOnly' => true,
                'path'     => '/',
            ],
        ],
        'log' => [
            'traceLevel' =>  0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['info', 'trace', 'error', 'warning'],
                    'logFile' => '@log/logs/backend/backend.log',
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],


        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '/' => 'site/index',

                //'<module:app>/<controller:\w+>/<action:\w+>' => '<controller>/<action>',
//                '<module:\w+>/<controller:\w+>/<action:\w+>' => '<module>/<controller>/<action>',

                'clients' => 'user_info/client/index',
                'rating' => 'user_info/rating/index',
                'competition' => 'user_info/competition/index',
                'clients_hide' => 'user_info/client/client-hide',
                'channel_hide' => 'user_info/client/hide-channel',


                'channel_vote' => 'user_info/client/vote-channel',
                'clients_vote' => 'user_info/client/client-vote',
                'clients_vote_video' => 'user_info/client/client-instanse',
            ],
        ],
    ],
    'params' => $params,
];
