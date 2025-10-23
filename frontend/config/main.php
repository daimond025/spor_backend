<?php

use backend\models\UserGoogle;

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/params.php',
    [ 'pathToFrontend' => getenv('FRONTEND_HOME')]
);

return [
    'name' => 'Disputes',
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),

    'bootstrap' => [
        'log',
        'app'
    ],
    'controllerNamespace' => 'frontend\controllers',

    // переопределение
    'modules' => [
        'app' => [
            'class' => 'frontend\modules\app\App',
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
            'parsers' => [
                'application/json' => [
                    'class' => \yii\web\JsonParser::class,
                    'asArray' => true,
                ],
            ],
        ],
        'view' => [
            'theme' => [
                'pathMap' => [
                    '@dektrium/user/views' => 'frontend\views\user'
                ],
            ],
        ],
        'user' => [
            'identityCookie' => [
                'name'     => '_frontendIdentity',
                'path'     => '/',
                'httpOnly' => true,
            ],
        ],
        'session' => [
            'name' => 'FRONTENDSESSID',
            'cookieParams' => [
                'httpOnly' => true,
                'path'     => '/',
            ],
        ],
        'authClientCollection' => [
            'class'   => \yii\authclient\Collection::className(),
            'clients' => [
                'google' => [
                    'class'        => 'dektrium\user\clients\Google',
                    'clientId'     => getenv('GOOGLE_CLIENT_ID'),
                    'clientSecret' => getenv('GOOGLE_SECRET'),
                ],
            ],
        ],
        'log' => [
            'traceLevel' =>  0,
            'targets' => [
//                [
//                    'class' => 'yii\log\FileTarget',
//                    'levels' => ['error'],
//                    'exportInterval' => 1,
//                    'logFile' => '@log/logs/frontend/frontend.log',
//                ],
                [
                    'class' => 'yii\log\DbTarget',
                    'categories' => [
                        UserGoogle::CATEGORY_GENERATION,
                        UserGoogle::CATEGORY_PLAYLISTS,
                        UserGoogle::CATEGORY_TREND ],
                    'levels' => ['error'],
                    'logVars' => []
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'enableStrictParsing' => true,
            'showScriptName' => false,
            'rules' => [
                '/' => 'site/index',
                'email/unsubscribe' => 'email/unsubscribe',

                //'<module:app>/<controller:\w+>/<action:\w+>' => '<controller>/<action>',
//                '<module:\w+>/<controller:\w+>/<action:\w+>' => '<module>/<controller>/<action>',

                'user-disputes/create' => 'app/user-disputes/create',
                'user-disputes/coins-add' => 'app/user-disputes/coins-add',
                'user-disputes/client-balance' => 'app/user-disputes/client-balance',

                'user-disputes/<action>' => 'app/user-disputes/<action>',

                'disputes/<action>' => 'app/disputes/<action>',
                'rating/<action>' => 'app/rating/<action>',
                'service/<action>' => 'app/service/<action>',

                'instant/<action>' => 'app/instant/<action>',

                'competition/<action>' => 'app/competition/<action>',

                'email/<action>' => 'app/email/<action>',

                'push/<action>' => 'app/push/<action>',



                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
//                '<controller:(user-disputes)}>/<action:\w+>' => '/app/<controller>/<action>',


            ],
        ],
    ],
    'params' => $params,
];
