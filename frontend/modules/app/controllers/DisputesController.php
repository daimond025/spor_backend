<?php

namespace frontend\modules\app\controllers;


use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Status;
use backend\models\TypeDispute;
use backend\models\Video;
use backend\models\vote\ClientVoteCategory;
use common\components\dispute\customiz\Customization;
use common\components\exception\UserException;
use common\components\video\youtube\VideoYoutube;
use common\models\User;
use frontend\modules\app\ErrorHandlerApp;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientHideChannel;
use frontend\modules\app\models\ClientHideDispute;
use frontend\modules\app\models\ClientInterestDispute;
use frontend\modules\app\models\ClientVoteDispute;
use yii\base\Exception;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use function GuzzleHttp\Promise\all;

class  DisputesController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'create' => ['GET', 'POST'],
                    'list' => ['GET', 'POST'],
                    'hide-dispute' => ['GET', 'POST'],
                    'vote-dispute' => ['GET', 'POST'],
                    'get-coins' => ['GET', 'POST'],
                    'client-dispute' => ['GET', 'POST'],
                    'client-lost' => ['GET', 'POST']
                ],
            ],
        ];
    }

    /** take coins for lost
     *
     * */
    public function actionClientLost()
    {

        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $model = new ClientVoteDispute(['scenario' => ClientVoteDispute::SCENARIO_DEL_LOST]);
        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);


        if ($model->load($params, '') && $model->validate()) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {

                $client = ClientDisputes::findOne([
                    'id' => $model->client_id
                ]);


                $dispute_lost = ClientVoteDispute::findOne([
                    'dispute_id' => $model->dispute_id,
                    'client_id' => $model->client_id
                ]);


                $dispute_lost->coins_win = 0;
                $dispute_lost->status = ClientVoteDispute::STATUS_LOST_TAKEN;

                if ($dispute_lost->save()){

                    $transaction->commit();
                    $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
                        'coins' => $client->coins
                    ]);
                }else{
                    throw new UserException();
                }

            } catch (UserException $e) {
                $transaction->rollBack();
                return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr];
            }
        } else {
            $errors = [];
            foreach ($model->errors as $key => $value) {
                array_push($errors, $value);
            }
            $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, $errors);

        }
    }

    /*
    * собирание всех проигранных  диспутов
    * */
    public function actionGetLostCoins(){
        $client = $this->getClient();

        list($code, $message,$coins ) = ClientVoteDispute::getAllLostCoins($client->id);
        $this->JsonDate($code, $message, [], [
            'coins' => $coins
        ]);

    }

    /** take coins for win
     *
     * */
    public function actionGetCoins()
    {
        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $model = new ClientVoteDispute(['scenario' => ClientVoteDispute::SCENARIO_TAKE_COINS]);
        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);

        if ($model->load($params, '') && $model->validate()) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {

                $client = ClientDisputes::findOne([
                    'id' => $model->client_id
                ]);


                $dispute_win = ClientVoteDispute::findOne([
                    'dispute_id' => $model->dispute_id,
                    'client_id' => $model->client_id
                ]);

                $client->coins += (int)$dispute_win->coins_win;
                $dispute_win->coins_win = 0;
                $dispute_win->status = ClientVoteDispute::STATUS_WIN_TAKEN;


                if (($client->save()) && ($dispute_win->save())){
                    $transaction->commit();

                    $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], [
                        'coins' => $client->coins
                    ]);
                }else{
                    throw new UserException();
                }

            } catch (UserException $e) {
                $transaction->rollBack();
                return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr];
            }
        } else {
            $errors = [];
            foreach ($model->errors as $key => $value) {
                array_push($errors, $value);
            }
            $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, $errors);

        }
    }

    /*
     * собирание всех победных диспутов
     * */
    public function actionGetWinCoins(){
        $client = $this->getClient();

        list($code, $message,$coins ) = ClientVoteDispute::getAllDisputes($client->id);

        $this->JsonDate($code, $message, [], [
            'coins' => $coins
        ]);

    }

    /** list client  disputes
     *
     * */
    public function actionClientDispute()
    {
        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $client_disputes = ClientVoteDispute::find()->alias('d')
            ->select(['d.*'])
            ->joinWith([
                'chanel',
                'types',
                'videos',
            ])
            ->orderBy(['d.time_end' => SORT_DESC])
            ->where(['client_id' => $client->id])
            ->andWhere(['not in', 'd.status', [ClientVoteDispute::STATUS_LOST_TAKEN, ClientVoteDispute::STATUS_WIN_TAKEN]])
//                ->createCommand()->getRawSql();
            ->asArray()->all();


        $result =  Dispute::formatedArrayClientDisputes($client_disputes);
        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], $result);

    }


    /** Vote for disputes
     *
     * */
    public function actionVoteDispute()
    {
        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $model = new ClientVoteDispute(['scenario' => ClientVoteDispute::SCENARIO_VOTE]);
        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);

        if ($model->load($params, '') && $model->validate()) {

            list($code, $message, $vote_id) = $model->safelySave();

            if ($code == ErrorHandlerApp::successCode) {

                // сохраняем в таблице  - выбирая предпочтения
                ClientInterestDispute::updateItem($client->id,$vote_id);

                $client = ClientDisputes::findModelByClientID($client_arr['client_id']);

                $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr,[], [
                    'coins' => $client->coins,
                    'coins_spent' => $model->coins,
                    'coins_win' => 2 * $model->coins,
                ]);
            } else {
                $this->JsonDate($code, $message);
            }
        } else {
            $errors = [];
            foreach ($model->errors as $key => $value) {
                array_push($errors, $value);
            }

            $this->JsonDate(ErrorHandlerApp::validateError, ErrorHandlerApp::validateErrorStr, $errors);
        }
    }

    /** Hide for disputes
     *
     * */
    public function actionHideDispute()
    {

        $client = $this->getClient();
        $client_arr['client_id'] = $client->id;

        $params = \Yii::$app->request->getBodyParams();
        $params = array_merge($params, $client_arr);

        // находим
        list($params,  $ans) = ClientHideChannel::analisHide($params);

        if ($ans !==  ErrorHandlerApp::successCode){
            return  $this->JsonDate(ErrorHandlerApp::validateError, $ans, []);
        }else{
            $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr);
        }
    }


    /** List active disputes
     *
     * */
    public function actionList()
    {
        $client = $this->getClient();

        // TODO выберем все акативные ид диспутов для video_id/channel_id
//        $active = Dispute::getActiveDisputeParams(['video_id', 'channel_id']);
//        $active_channel =  isset($active['channel_id']) ? $active['channel_id'] : [];

        // за что он уже проголосовал - и активно в данный момент
        $ret = ClientVoteDispute::getClintVoteDispute($client->id);
        $client_vote_dispute = isset($ret['dispute_ids'] ) ? $ret['dispute_ids'] : [];

        $hide_dispute = ClientHideDispute::getHideDisputes($client->id);
        $hide_dispute = array_merge($hide_dispute, $client_vote_dispute);

        // получение активных диспутов вместо топов по категориям видео
        $dispute_cat_arr = Customization::getClientVideoCategory($client->id, $hide_dispute);
        $top = isset($dispute_cat_arr['dispute'] ) ? $dispute_cat_arr['dispute'] : [];
        $top_ids= isset($dispute_cat_arr['dispute_ids'] ) ? $dispute_cat_arr['dispute_ids'] : [];

        if (count($top) == 0){
            // выберем топ каналок - за которые пока еще голосовалт
            $top_dispute_arr = Dispute::getTopDispute($hide_dispute, $client->id);
            $top = isset($top_dispute_arr['dispute_top'] ) ? $top_dispute_arr['dispute_top'] : [];
            $top_ids= isset($top_dispute_arr['dispute_ids'] ) ? $top_dispute_arr['dispute_ids'] : [];
            $hide_dispute = array_merge($hide_dispute, $top_ids);
        }else{
            $hide_dispute = array_merge($hide_dispute, $top_ids);
        }

        // получение списка тех каналок за котоыре он голсовал
        $dispute_category = Dispute::getDisputeByCategory($client->id, $hide_dispute);
        $dispute_show = array_merge($top,$dispute_category );

        ClientVoteCategory::refreshClientCategory($client->id);
        $this->JsonDate(ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, [], $dispute_show);

    }

    public function JsonDate($code, $message, $errors = [], $data = [])
    {
            $mes['code'] = $code;
            $mes['message'] = $message;
            $mes['errors'] = $errors;
            $mes['data'] = $data;
            $this->asJson($mes);
    }

    /**
     **
     *
     * @return  ClientDisputes
     * */
    public function getClient()
    {
        $request = \Yii::$app->request;
        $mail = ($request->isPost) ? $request->post('email') : $request->get('email');
        if (!isset($mail)) {
            throw  new UserException(ErrorHandlerApp::requestEmailStr, ErrorHandlerApp::requestEmail);
        }

        $client = ClientDisputes::findOne([
            'email' => $mail
        ]);

        if (!$client) {
            throw  new UserException(ErrorHandlerApp::notFindClientStr, ErrorHandlerApp::notFindClient);
        }

        return $client;
    }

    public static function prettyIntValue($value)
    {
        return number_format($value, 0, '', ' ');
    }
}