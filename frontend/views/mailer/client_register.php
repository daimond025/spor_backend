<?php

use frontend\modules\app\models\ClientVoteDispute;
use yii\helpers\Html;
use yii\helpers\Url;


/* @var $this \yii\web\View view component instance */
/* @var $message \yii\mail\BaseMessage instance of newly created mail message */

/* @var string $logo */
/* @var string $unscribe_url */
/* @var $client \frontend\modules\app\models\ClientDisputes view component instance */

$coin = $client->coins;  // кол-*ва монет

?>
<table style="border-collapse: collapse; table-layout: auto ; border-spacing: 0;
        mso-table-lspace: 0; mso-table-rspace: 0; vertical-align: top; min-width: 320px; Margin: 0 auto;
        width:100%;" cellpadding="0" cellspacing="0">
    <tbody style="background: rgb(123,44,191);">
    <tr style="vertical-align: top">
        <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">

            <div class="u-row-container" style="padding: 0; background-color: transparent">
                <div class="u-row"
                     style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;
                     word-break: break-word;background-color: transparent; margin-bottom: 20px">
                </div>
            </div>


            <div class="u-row-container" style="padding: 0; background-color: transparent">
                <div class="u-row" style="Margin: 0 auto; min-width: 320px; max-width: 600px;overflow-wrap: break-word;
                    word-wrap: break-word; word-break: break-word; background-color: #ffffff;">

                    <div class="u-col u-col-100"
                         style="max-width: 320px; min-width: 600px; display: table-cell; vertical-align: top;">

                        <table style="font-family:'Cabin',sans-serif;" role="presentation" cellpadding="0"
                               cellspacing="0" width="100%" border="0">
                            <tbody>
                            <tr>
                                <td style="overflow-wrap:break-word;word-break:break-word;padding:20px;font-family:'Cabin',sans-serif;"
                                    align="left">

                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td style="padding-right: 0px;padding-left: 0px;" align="center">
                                                <img align="center" border="0" src="<?= $logo; ?>"
                                                     alt="Image" title="Image"
                                                     style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 50%;max-width: 179.2px;"
                                                     width="180"/>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            <div class="u-row-container" style="padding: 0; background-color: transparent">
                <div class="u-row" style="Margin: 0 auto; min-width: 320px; max-width: 600px;overflow-wrap: break-word;
                    word-wrap: break-word; word-break: break-word; background-color: #ffffff;">

                    <div class="u-col u-col-100"
                         style="max-width: 320px; min-width: 600px; display: table-cell; vertical-align: top;">

                        <table style="font-family:'Cabin',sans-serif;" role="presentation" cellpadding="0"
                               cellspacing="0" width="100%" border="0">
                            <tbody>
                            <tr>
                                <td style="overflow-wrap:break-word;word-break:break-word;padding:20px;font-family:'Cabin',sans-serif;"
                                    align="left">

                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td style="padding-right: 0px;padding-left: 0px;" align="center">

                                                <div
                                                    style="line-height: 160%; text-align: center; word-wrap: break-word;">
                                                    <p style="font-size: 14px; line-height: 160%;"><span
                                                            style="font-size: 22px; line-height: 35.2px;">Привет  <?= $client->email ?>!</span>
                                                    </p>
                                                    <span style="font-size: 16px; line-height: 35.2px;">Пользователь с таким email зарегестрирован на сайтe
                                                        <a href="<?php echo getenv('URL_APP')?>" target="_blank">
                                                                stakeon.online
                                                        </a>
                                                    </span>
                                                    <p style="font-size: 16px; line-height: 160%;">
                                                        <span>
                                                                Проверь на сколько хорошо ты разбираешься в YouTube – угадывай количество просмотров!
                                                        </span>
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>


            <div class="u-row-container" style="padding: 0px;background-color: transparent">
                <div class="u-row"
                     style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">
                    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">

                        <div class="u-col u-col-100"
                             style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
                            <div style="width: 100% !important;">

                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td style="padding-right: 0px;padding-left: 0px;" align="center">
                                            <div style="line-height: 160%; text-align: center; word-wrap: break-word;">
                                                <p style="font-size: 16px; line-height: 160%;">
                                                    <span
                                                        style="font-size: 18px; line-height: 28.8px;">  Ваш баланс <?= $coin ?> монет.
                                                        Попробуй еще выиграть! </span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>

                                <table style="font-family:'Cabin',sans-serif;" role="presentation" cellpadding="0"
                                       cellspacing="0" width="100%" border="0">
                                    <tbody>
                                    <tr>
                                        <td style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:'Cabin',sans-serif;"
                                            align="left">

                                            <div align="center">
                                                <a href="<?php echo getenv('URL_APP')?>" target="_blank"
                                                   style="box-sizing: border-box;display: inline-block;font-family:'Cabin',sans-serif;text-decoration: none;
                                                       -webkit-text-size-adjust: none;text-align: center;color: #FFFFFF;
                                                        background-color: rgb(123,44,191);  border-radius: 4px;-webkit-border-radius: 4px;
                                                        -moz-border-radius: 4px; width:auto; max-width:100%;
                                                         overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
                                                        <span style="display:block;padding:14px 44px 13px;line-height:120%;"><span
                                                                style="font-size: 16px; line-height: 19.2px;"><strong>

                                                                    <span style="line-height: 19.2px; font-size: 16px;">Возвратиться в игру! </span></strong</span>
                                                    </span>
                                                </a>
                                            </div>

                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                                <table style="font-family:'Cabin',sans-serif;" role="presentation" cellpadding="0"
                                       cellspacing="0" width="100%" border="0">
                                    <tbody>
                                    <tr>
                                        <td style="overflow-wrap:break-word;word-break:break-word;padding:33px 55px 60px;font-family:'Cabin',sans-serif;"
                                            align="left">

                                            <div style="line-height: 160%; text-align: center; word-wrap: break-word;">
                                                <p style="line-height: 160%; font-size: 14px;"><span
                                                        style="font-size: 18px; line-height: 28.8px;"> Компания STAKEON</span>
                                                </p>
                                            </div>

                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                                <table style="font-family:'Cabin',sans-serif;" role="presentation" cellpadding="0"
                                       cellspacing="0" width="100%" border="0">
                                    <tbody>
                                    <tr>
                                        <td style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:'Cabin',sans-serif;"
                                            align="left">

                                            <div align="center">
                                                <a href="<?php echo $unscribe_url?>" target="_blank"
                                                   style="box-sizing: border-box;display: inline-block;font-family:'Cabin',sans-serif;text-decoration: none;
                                                       -webkit-text-size-adjust: none;text-align: center;color: #FFFFFF;
                                                        background-color: rgb(0,0,0);  border-radius: 4px;-webkit-border-radius: 4px;
                                                        -moz-border-radius: 4px; width:auto; max-width:100%;
                                                         overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
                                                        <span style="display:block;padding:14px 44px 13px;line-height:120%;"><span
                                                                style="font-size: 16px; line-height: 19.2px;"><strong>

                                                                    <span style="line-height: 19.2px; font-size: 16px;">Отписать от рассылки! </span></strong</span>
                                                    </span>
                                                </a>
                                            </div>

                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </td>
    </tr>
    </tbody>
</table>