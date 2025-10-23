<?php

namespace common\components\dispute\customiz;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Status;
use backend\models\vote\ClientVoteCategory;
use frontend\modules\app\models\ClientVideoCategory;
use frontend\modules\app\models\ClientVoteDispute;
use yii\helpers\ArrayHelper;

class Customization
{

    const savePrefer = 2 * 60 * 60 * 24;
    const redisKey = 'client_prefer';


    // общая функция сохранения предпочтений
    public function costomizeDispute(ClientVoteDispute $vote)
    {
        // сохраненеи по категориям
        ClientVoteCategory::updateItem($vote->client_id, $vote->category_channel);

        // соранение категорий видео пользоваля в БД
        self::clientVote($vote);
    }

    public static function clientVote(ClientVoteDispute $vote)
    {
        $client_id = $vote->client_id;
        $video_category = $vote->category_id;

        $client_category = ClientVideoCategory::find()->where([
            'client_id' => $client_id,
        ])->one();

        if (!$client_category) {
            $client_category = new ClientVideoCategory();
            $client_category->client_id = $client_id;
            $client_category->video = [];
        }
        $client_category->addCategory($video_category);

        $client_category->save();
    }


    // получим категории видео которые за которые он голсовал
    public static function getClientVideoCategory($client_id, $hide_dispute)
    {
        $client_category = ClientVideoCategory::find()->where([
            'client_id' => $client_id,
        ])->one();

        if ($client_category and (count($client_category->video) > 0)) {
            $videos_category = array_keys($client_category->video);

            $vote_the = time() + Dispute::threshold_vote;

            $disputes = Dispute::find()
                ->alias('d')
                ->select(['d.*'])
                ->joinWith([
                    'chanel ch',
                    'types',
                    'videos',
                    'status',
                ])
                ->where(['d.status_id' => Status::STATUS_ACTIVE])
                ->andWhere(['in', 'd.category_id', $videos_category])
                ->andWhere(['>=', 'd.time_end_vote', $vote_the])
                ->andFilterWhere(['not in', 'd.dispute_id', $hide_dispute])
                ->orderBy([
                    'd.count' => SORT_DESC,
                    'd.duration' => SORT_ASC,
                ])
                ->limit(Chanel::CAT_VIDEO)
                ->asArray()->all();

            $dispute_ids = [];
            foreach ($disputes as $dispute) {
                $dis_id = ArrayHelper::getValue($dispute, 'dispute_id');
                if (!is_null($dis_id)) {
                    $dispute_ids[] = $dis_id;
                }
            }

            $formated_dispute = Dispute::formatedArrayActiveDisputes($disputes, $client_id);
            return [
                'dispute_ids' => $dispute_ids,
                'dispute' => $formated_dispute
            ];
        }else{
            return [
                'dispute_ids' => [],
                'dispute' => []
            ];
        }


    }
}