<?php

namespace common\components\dispute;


use backend\models\Dispute;
use backend\models\TypeDispute;
use backend\models\UserGoogle;
use backend\models\Video;
use common\components\dispute\struct\DisputStruct;
use common\components\exception\UserException;
use common\components\exception\UserRequestException;
use common\components\ProcessDisputes;
use common\components\serviceEngine\ServiceEngine;
use common\components\video\youtube\VideoYoutube;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientVoteDispute;
use yii\base\BaseObject;
use yii\base\Component;
use yii\base\ErrorException;
use yii\helpers\Json;

class AnalisDispute
{
    protected $type_list = [];

    const dispuesTimerOver = 60 * 60 ;

    public function __construct()
    {
        $this->init();
    }

    public function init()
    {
        $this->types_disput = TypeDispute::find()->asArray()->all();
        $this->formatedTypeDisput();
    }


    public function formatedTypeDisput()
    {
        $typeDisputs = TypeDispute::find()->asArray()->all();
        foreach ($typeDisputs as $item) {
            $type = $item['name'];
            if (isset($this->type_list[$type])) {
                $add = [
                    'id' => $item['id'],
                ];

                $this->type_list[$type] = $add;

            } else {
                $add = [
                    'id' => $item['id'],
                    'text' => $item['text']
                ];
                $this->type_list[$type] = $add;
            }
        }

    }

    public function analisVote($dispute_id, $first = true)
    {
        try {
            $clients_vote = ClientVoteDispute::find()->where([
                'dispute_id' => $dispute_id,
                'status' => ClientVoteDispute::STATUS_DEFAULT])->all();

            if (count($clients_vote) == 0) {
                return 2;
            }


            // параметры из редиса для принудительнного закрытия
            $dispute_redis =   \Yii::$app->disputes_list->executeCommand('hget', [Dispute::main_key, $dispute_id]);
            $dispute_redis = isset($dispute_redis) ? unserialize($dispute_redis) : [];
            $forse_close = isset($dispute_redis['force_close']) ? true: false;


            $client = $clients_vote[0];
            $video_static = VideoYoutube::getVideoParams($client->video);

            $win_all = false;
            if ((($video_static === -1) || is_null($video_static)) || $forse_close) {
                $win_all = true;
            }


//            $transaction = \Yii::$app->db->beginTransaction();
            foreach ($clients_vote as $client) {
                if (!$win_all) {
                    // за что он голосовал
                    $type = $client->type;
                    $compare = (int)($client->compare);

                    $count_goal = (int)$client->count_goal;
                    $count_now = (int)$video_static->{$type};

                    $win = false;
                    if (($compare === TypeDispute::TYPE_LESS) && ($count_now <= $count_goal)) {
                        $win = true;
                    } elseif (($compare === TypeDispute::TYPE_MORE) && ($count_now >= $count_goal)) {
                        $win = true;
                    }

                    if (!$win) {
                        $client->status = ClientVoteDispute::STATUS_LOSS;
                        $client->count_now = $count_now;
                    } else {
                        $client->count_now = $count_now;
                        $client->status = ClientVoteDispute::STATUS_WIN;
                        $client->coins_win = (int)ceil( $client->coins  * 2);
                    }
                    $client->update();

                } else {
                    $client->status = ClientVoteDispute::STATUS_WIN;
                    $client->coins_win = ($client->coins >= 0) ? (int)ceil( $client->coins * 2):0;
                    $client->update();
                }
            }

//            $transaction->commit();
            return 1;
        } catch (\Exception $e) {
//            $transaction->rollBack();
            \Yii::error($e->getMessage(), $category = UserGoogle::CATEGORY_ANALIS);
            $this->analisVote($dispute_id, $first = false);
        }
    }


    // функуия коррекции диспутов (зависших)
    public function correctDisputes(){
        $dispute_coorect = Dispute::find()->where(
            [ "<", 'time_end',  time() - self::dispuesTimerOver]
        )->all();


        foreach ( $dispute_coorect as $dis_item){

            $this->analisVote($dis_item->dispute_id);

            $dispute_redis =  \Yii::$app->disputes_list->executeCommand('hget', [Dispute::main_key, $dis_item->dispute_id]);
            $dispute_redis = isset($dispute_redis) ? unserialize($dispute_redis) : [];

            if ((count($dispute_redis) > 0) && (isset($dispute_redis['dispute_id'] ))){
                ProcessDisputes::stopDisputes($dispute_redis);
            }else{
                var_dump('Удалание диппута ' . $dis_item->dispute_id);
                $dis_item->delete();
            }
        }
    }

    // функция корректировка ставки
    public function correctVoteDisputes(){
        $clients_vote = ClientVoteDispute::find()
            ->where(['status' => ClientVoteDispute::STATUS_DEFAULT])
            ->andWhere( [ "<", 'time_end',  time() - self::dispuesTimerOver])->all();

        if (count($clients_vote) == 0) {
            return 1;
        }

        try {
            $transaction = \Yii::$app->db->beginTransaction();
            foreach ($clients_vote as $client) {

                // переопределение
                $dispute_redis =   \Yii::$app->disputes_list->executeCommand('hget', [Dispute::main_key, $client->dispute_id]);
                $dispute_redis = isset($dispute_redis) ? unserialize($dispute_redis) : [];
                $forse_close = isset($dispute_redis['force_close']) ? true: false;

                $video_static = VideoYoutube::getVideoParams($client->video);

                $win_all = false;
                if ((($video_static === -1) || is_null($video_static)) || $forse_close) {
                    $win_all = true;
                }

                if (!$win_all) {
                    // за что он голосовал
                    $type = $client->type;
                    $compare = (int)($client->compare);

                    $count_goal = (int)$client->count_goal;
                    $count_now = (int)$video_static->{$type};

                    $win = false;
                    if (($compare === TypeDispute::TYPE_LESS) && ($count_now <= $count_goal)) {
                        $win = true;
                    } elseif (($compare === TypeDispute::TYPE_MORE) && ($count_now >= $count_goal)) {
                        $win = true;
                    }

                    if (!$win) {
                        $client->status = ClientVoteDispute::STATUS_LOSS;
                        $client->count_now = $count_now;
                    } else {
                        $client->count_now = $count_now;
                        $client->status = ClientVoteDispute::STATUS_WIN;
                        $client->coins_win =  $client->coins  * 2;
                    }
                    $client->update();

                } else {
                    $client->status = ClientVoteDispute::STATUS_WIN;
                    $client->coins_win =   ($client->coins >= 0)  ? $client->coins  * 2 : 0;
                    $client->update();
                }
                var_dump( ' Поравлено ' . $client->id);
            }

            $transaction->commit();
            return 1;

        }catch (\Exception $e) {
            $transaction->rollBack();
            \Yii::error($e->getMessage(), $category = UserGoogle::CATEGORY_ANALIS);
            $this->correctVoteDisputes();
        }
    }
}