<?php

namespace common\components\instant;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Status;
use backend\models\Video;
use backend\models\vote\ClientVoteCategory;
use common\components\exception\UserException;
use common\components\video\youtube\VideoYoutube;
use frontend\modules\app\ErrorHandlerApp;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientInstantVideo;
use frontend\modules\app\models\ClientVoteVideo;
use yii\base\Component;
use yii\helpers\ArrayHelper;

class InstantCreate extends Component
{
    const general_key = 'count_';
    const keyCountVideoDuration = 60 * 60; // 1 час

    const countChooseInstant = 30;
    const countInstant = 2;

    const prefix_1 = '_left';
    const prefix_2 = '_rigth';

    // параметры для группового запроса
    const view_left = 'videoCountViews_left';

    const videoLeft = 'video_left';
    const videoRigth = 'video_rigth';

    // массив параметров видео
    const COMMENT = 'comment';
    const VIEW = 'view';
    const LIKE = 'like';
    const DISLIKE = 'dislike';

    const TYPE = [
        self::VIEW,
    ];


    // получение ключа - по категории
    public static function getCountKey($category = null)
    {
        $key = ClientVoteCategory::getCategoryNameById($category);
        return self::general_key . $key;
    }

    // заноссим в кеш количество видео
    public static function getCountVideos($category)
    {
        $cache = \Yii::$app->cache;

        $key = self::getCountKey($category);

        $count_video = $cache->get($key);

        $count_video = false;
        if ($count_video === false) {

            $count_video = Video::find()
                ->alias('v')
                ->joinWith([
                    'channel ch'
                ])
                ->andWhere(['ch.category_custom' => $category])
                ->count();

            $cache->set($key, $count_video, self::keyCountVideoDuration);
        }

        return $count_video;
    }

    // заноссим в кеш количество ТОП видео
    public static function getCountTopVideos($category)
    {
        $cache = \Yii::$app->cache;

        $key = self::getCountKey($category);

        $count_video = $cache->get($key);

        $count_video = false;
        if ($count_video === false) {

            $count_video = Video::find()
                ->alias('v')
                ->joinWith([
                    'channel ch'
                ])
                ->andWhere(['ch.top' => 1])
                ->count();

            $cache->set($key, $count_video, self::keyCountVideoDuration);
        }

        return $count_video;
    }

    // задать смещение слученое число
    public static function getRandomOffset($category = 0, $top = false)
    {
        if (!$top) {
            $count_video = self::getCountVideos($category);
            return random_int(0, $count_video - 100);
        } else {
            $count_video = self::getCountTopVideos($category);
            return random_int(0, $count_video - 1);
        }

    }

    // задать что сравниваем
    public static function getTypeCompare()
    {
        return self::VIEW;
    }

    // получение видое мометальных споров по категориям
    public static function getCategoryDispute($hide_video, $category)
    {
        $offset = self::getRandomOffset($category);
        $compare = self::getTypeCompare();

        $video = Video::find()
            ->alias('v')
            ->joinWith([
                'channel ch'
            ])
            ->andWhere(['ch.category_custom' => $category])
            ->andFilterWhere(['not in', 'v.id', $hide_video])
            ->limit(self::countChooseInstant)
            ->offset($offset)
            ->orderBy([
                'v.' . $compare => SORT_DESC
            ])
            ->asArray()->all();

        return self::randomSelectVideo($video);
    }

    // получение видое мометальных споров по категориям
    public static function getTopVideo($hide_video, $category)
    {

        $offset = self::getRandomOffset($category, true);
        $compare = self::getTypeCompare();

        $video = Video::find()
            ->alias('v')
            ->joinWith([
                'channel ch'
            ])
            ->andWhere(['ch.top' => 1])
            ->andFilterWhere(['not in', 'v.id', $hide_video])
            ->limit(self::countChooseInstant)
            ->offset($offset)
            ->orderBy([
                'v.' . $compare => SORT_DESC
            ])
            ->asArray()->all();

        // случаное перемшивание массива
        return self::randomSelectVideo($video);
    }

    public static function randomSelectVideo($video = [])
    {
        $videoTaken = [];
        $videoIndex = array_rand($video, self::countInstant);
        foreach ($videoIndex as $index) {
            $videoTaken[] = $video[$index];
        }
        return $videoTaken;
    }

    // получение просмотров для левых видео и перезапись их
    public static function getLeftVideoView($videos_top, $videos_cat)
    {
        $videos = array_merge($videos_top, $videos_cat);

        $video_arr_ids = [];
        foreach ($videos as $video) {
            $videoLeft = ArrayHelper::getValue($video, self::videoLeft);
            $videoRigth = ArrayHelper::getValue($video, self::videoRigth);
            if (!is_null($videoLeft)) {
                $video_arr_ids[] = $videoLeft;
            }
            if (!is_null($videoRigth)) {
                $video_arr_ids[] = $videoRigth;
            }
        }


        // обнвление количества просмотров
        $video_key = implode(',', $video_arr_ids);
        VideoYoutube::getVideoParamsAPI($video_key);

        $videIdView = self::getReformattedIdView($video_arr_ids);

        // заново пересобираем массив данных
        $videos_review = [];
        foreach ($videos as $video) {
            $videoLeft = ArrayHelper::getValue($video, self::videoLeft);
            $videoRight= ArrayHelper::getValue($video, self::videoRigth);

            // перезаписываем у массива количество просмотров левого видео
            if (isset($videIdView[$videoLeft]) && ((int)$videIdView[$videoLeft] > 0)) {
                $video[self::view_left] = Dispute::prettyIntValue($videIdView[$videoLeft]);
                $videos_review[] = $video;
            }
        }
        return $videos_review;

    }

    // структура id - > количество просмотров
    public static function getReformattedIdView($video_arr_ids)
    {
        if (count($video_arr_ids) == 0) {
            return [];
        }

        $id_view = [];
        $videos_db = Video::find()->select('video, view')
            ->where(['in', 'video', $video_arr_ids])
            ->asArray()->all();
        foreach ($videos_db as $video) {
            $id = ArrayHelper::getValue($video, 'video');
            $view = ArrayHelper::getValue($video, 'view');

            if ($id & $view) {
                $id_view[$id] = $view;
            }
        }
        return $id_view;
    }

    // получение списка пары видео по категориям + предпочтениям
    public static function getListInstance($client_id = null, $hide_video = [])
    {

        // сначала получение лимитов по категориям
        $category_client = ClientVoteCategory::getLimitByCategory($client_id);


        $video_category = [];
        // перебор по категориям
        foreach ($category_client as $category => $limit) {
            // перебор по количеству
            for ($i = 0; $i < $limit; $i++) {
                $videos = self::getCategoryDispute($hide_video, $category);

                if (count($videos) == self::countInstant) {
                    // сформируем список
                    list($item_isntance, $video_ids) = self::formatedArrayVideo($videos);
                    $video_category[] = $item_isntance;

                    $hide_video = array_merge($hide_video, $video_ids);
                }
            }
        }
        return $video_category;
    }

    public static function getTopVideos($hide_video = [])
    {
        $video_category = [];
        for ($i = 0; $i < Chanel::TOP_SHOW; $i++) {

            $videos = self::getTopVideo($hide_video, Chanel::CAT_TOP);

            if (count($videos) == self::countInstant) {
                // сформируем список
                list($item_isntance, $video_ids) = self::formatedArrayVideo($videos);

                $video_category[] = $item_isntance;

                $hide_video = array_merge($hide_video, $video_ids);
            }
        }

        return [$hide_video, $video_category];

    }

    // функция кореекции массива видео
    public static function formatedArrayVideo($data = [])
    {
        shuffle($data);
        $video_id = [];
        $videos = [];
        // определяет первый/второй элемент
        $selectFirst = true;
        foreach ($data as $video) {
            $video_add = [];


            // по умолчанию
            $video_add['videoImage'] = '';
            if ($selectFirst) {
//                $key_video = ArrayHelper::getValue($video, 'video', '');
//                $video_param= VideoYoutube::getVideoParamsAPI($key_video);
                $video_add['videoCountViews'] = ""; // Dispute::prettyIntValue($video_param->view);
            } else {
                $video_add['videoCountViews'] = "";
            }

            $video_add['videoPublishAt'] = '';
            $video_add['channelName'] = '';
            $video_add['channelImage'] = '';
            $video_add['channelSubsCount'] = 0;

            $video_add['videoId'] = ArrayHelper::getValue($video, 'id', '');
            $video_add['video'] = ArrayHelper::getValue($video, 'video', '');
            $video_add['videoName'] = ArrayHelper::getValue($video, 'title', '');


            if (!empty($video['image_maxres'])) {
                $video_add['videoImage'] = $video['image_maxres'];
            } elseif (!empty($video['image_medium'])) {
                $video_add['videoImage'] = $video['image_medium'];
            } elseif (!empty($video['image_high'])) {
                $video_add['videoImage'] = $video['image_high'];
            }

            $video_add['videoPublish'] = date("d-m-Y H:i:s", $video['publish_at']);
            $video_add['videoPublishAt'] = Video::getPrasePublishAt($video['publish_at']);
            $video_add['viewCountOld'] = ArrayHelper::getValue($video, 'view', '');


            if (is_array($video['channel'])) {
                $video_add['channelName'] = ArrayHelper::getValue($video, 'channel.channel_name', '');
                $video_add['channelImage'] = ArrayHelper::getValue($video, 'channel.thumbnails_default', '');
                $video_add['channelSubsCount'] = Dispute::prettyIntValue(ArrayHelper::getValue($video, 'channel.subs', 0));
            }

            $videos[] = self::renameColumn($video_add, $selectFirst);

            $video_id[] = $video_add['videoId'];

            $selectFirst = false;
        }
        $videos = array_merge($videos[0], $videos[1]);
        return [$videos, $video_id];
    }

    public static function renameColumn($video_add, $selectFirst)
    {
        $video = [];

        foreach ($video_add as $key => $value) {
            if ($selectFirst) {
                $key_review = $key . self::prefix_1;
            } else {
                $key_review = $key . self::prefix_2;
            }
            $video[$key_review] = $value;
        }
        return $video;

    }


    // сохранение просмотренных/спрятанных видео клиентом
    public static function saveVideosVote(ClientDisputes $client, ClientVoteVideo $vote, $hide = false)
    {
        $client_video = ClientInstantVideo::find()
            ->where(['client_id' => $client->id])->one();

        if (!$client_video) {
            $client_video = new ClientInstantVideo();
            $client_video->client_id = $client->id;
            $client_video->video = [];
        }

        $client_video->processConsiderVideo($vote);
        $client_video->save();

        if (!$hide) {
            // Find category
            $channel_category = Video::findCategoryVideo($vote->video_left);
            ClientVoteCategory::updateItem($client->id, $channel_category);
        }


    }

}
