<?php
/* @var $directoryAsset string */
?>

<aside class="main-sidebar">

    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?= $directoryAsset ?>/img/user2-160x160.jpg" class="img-circle" alt="User Image"/>
            </div>
            <div class="pull-left info">
                <p>Alexander Pierce</p>

                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <!-- search form -->
        <form action="#" method="get" class="sidebar-form">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Search..."/>
              <span class="input-group-btn">
                <button type='submit' name='search' id='search-btn' class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
            </div>
        </form>
        <!-- /.search form -->

        <?= dmstr\widgets\Menu::widget(
            [
                'options' => ['class' => 'sidebar-menu tree', 'data-widget'=> 'tree'],
                'items' => [
                    ['label' => 'Menu Dispute', 'options' => ['class' => 'header']],
                    ['label' => 'Disputes', 'icon' => 'file-code-o', 'url' => ['/dispute']],
                    ['label' => 'Chanels', 'icon' => 'file-code-o', 'url' => ['/chanel']],
                    ['label' => 'Videos', 'icon' => 'file-code-o', 'url' => ['/chanel/videos']],
                    ['label' => 'Google accounts', 'icon' => 'file-code-o', 'url' => ['/user-google']],
                    ['label' => 'Translate', 'icon' => 'file-code-o', 'url' => ['/translate']],


                    ['label' => 'Login', 'url' => ['site/login'], 'visible' => Yii::$app->user->isGuest],
                    [
                        'label' => 'Клиенты',
                        'icon' => 'share',
                        'url' => '#',
                        'items' => [
                            ['label' => 'Клиенты', 'icon' => 'user-o', 'url' => ['/clients'],],
                            ['label' => 'Рейтинг', 'icon' => 'user-o', 'url' => ['/rating'],],
                            ['label' => 'Розыгрыши', 'icon' => 'user-o', 'url' => ['/competition'],],
                            ['label' => 'Каналы клиентов', 'icon' => 'user-o', 'url' => ['/channel_vote'],],
                            ['label' => 'Пропуск каналов', 'icon' => 'user-o', 'url' => ['/channel_hide'],],
                        ]
                    ],

                    [
                        'label' => 'Ставки',
                        'icon' => 'share',
                        'url' => '#',
                        'items' => [
                            ['label' => 'Настройки', 'icon' => 'file-code-o', 'url' => ['/setting/setting'],],

                            ['label' => 'Ставки', 'icon' => 'user-o', 'url' => ['/clients_vote'],],
                            ['label' => 'Ставки по видео', 'icon' => 'user-o', 'url' => ['/clients_vote_video'],],
//                            ['label' => 'Пропуск диспутов', 'icon' => 'user-o', 'url' => ['/clients_hide'],],

                            ['label' => 'Gii', 'icon' => 'file-code-o', 'url' => ['/gii'],],
                            ['label' => 'Debug', 'icon' => 'dashboard', 'url' => ['/debug'],],
                            [
                                'label' => 'Level One',
                                'icon' => 'circle-o',
                                'url' => '#',
                                'items' => [
                                    ['label' => 'Level Two', 'icon' => 'circle-o', 'url' => '#',],
                                    [
                                        'label' => 'Level Two',
                                        'icon' => 'circle-o',
                                        'url' => '#',
                                        'items' => [
                                            ['label' => 'Level Three', 'icon' => 'circle-o', 'url' => '#',],
                                            ['label' => 'Level Three', 'icon' => 'circle-o', 'url' => '#',],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],

//                    [
//                        'label' => 'Some tools',
//                        'icon' => 'share',
//                        'url' => '#',
//                        'items' => [
//                            ['label' => 'Настройки', 'icon' => 'file-code-o', 'url' => ['/setting/setting'],],
//                            ['label' => 'Gii', 'icon' => 'file-code-o', 'url' => ['/gii'],],
//                            ['label' => 'Debug', 'icon' => 'dashboard', 'url' => ['/debug'],],
//                            [
//                                'label' => 'Level One',
//                                'icon' => 'circle-o',
//                                'url' => '#',
//                                'items' => [
//                                    ['label' => 'Level Two', 'icon' => 'circle-o', 'url' => '#',],
//                                    [
//                                        'label' => 'Level Two',
//                                        'icon' => 'circle-o',
//                                        'url' => '#',
//                                        'items' => [
//                                            ['label' => 'Level Three', 'icon' => 'circle-o', 'url' => '#',],
//                                            ['label' => 'Level Three', 'icon' => 'circle-o', 'url' => '#',],
//                                        ],
//                                    ],
//                                ],
//                            ],
//                        ],
//                    ],
                ],
            ]
        ) ?>

    </section>

</aside>
