<?php

namespace common\components\video\youtube;


use backend\models\Chanel;
use backend\models\UserGoogle;
use backend\models\Video;
use backend\models\YoutubeVideoCategory;
use common\components\exception\UserException;
use common\components\exception\UserRequestException;
use common\components\Youtube;
use Google\Client;
use yii\base\Component;
use yii\db\Query;
use yii\httpclient\Client as ClientRequest;

class VideoYoutube
{
    const keyTrend = 'trend';
    const keyTrendDuration = 5 * 60;

//    const LABEL_LIKE_DISLIKE = '"sentimentBarRenderer":';
    const LABEL_LIKE_DISLIKE = ' likes"';
    const LABEL_COUNT = 'interactionCount';

    const baseUrlVideo = 'https://www.youtube.com/watch';

    /**
     * get trend list
     *
     * @param string $video
     * @return boolean
     */
    public static function getTrendVideo($video = '')
    {
        if (!isset($video)) {
            return false;
        }

        $cache = \Yii::$app->cache;
        $trends = null;

        $trends = $cache->get(self::keyTrend);
        if ($trends === false) {
            $trends = self::getMostPopularVideo();

            if (is_null($trends)) {
                return $trends;
            }

            $cache->set(self::keyTrend, $trends, self::keyTrendDuration);
        }

        $index = array_search($video, $trends);

        return is_int($index) ? (int)$index + 1 : 0;

    }

    public static function getMostPopularVideo($region = 'ru')
    {
        $google_cull = UserGoogle::findValidUser();
        try {
            if ($google_cull) {
                $service = self::GoogleClient($google_cull);

                $queryParams = [
                    "part" => "id",
                    'chart' => 'mostPopular',
                    'regionCode' => $region,
                    "maxResults" => 50,
                ];

                $top = [];
                $response = $service->videos->listVideos('snippet,contentDetails,statistics', $queryParams);
                foreach ($response->getItems() as $key => $val) {
                    if (isset($val->id)) {
                        $top[] = $val->id;
                    }
                }
                return $top;
            } else {
                \Yii::error('Вообще нет валидных ключей!', $category = UserGoogle::CATEGORY_TREND);
                return null;
            }

        } catch (\Exception $e) {
            UserGoogle::setInActive($google_cull);
            \Yii::error('users with email' . strval($google_cull->user) . ' has invalid key', $category = UserGoogle::CATEGORY_TREND);
            return self::getMostPopularVideo();
        }
    }

    public static function getVideoParams($video)
    {
        $Video = Video::find()->where(['video' => $video])->one();

        if ($Video) {
//           $likes =  self::getVideoDis_Likes($video);
            $likes = [];
            $viewCount = self::getVideoViews($video);

            if (is_null($viewCount)) {
                return VideoYoutube::getVideoParamsAPI($video);
            } else {
                $like = isset($likes['like']) ? $likes['like'] : 0;
                $dis = isset($likes['dis']) ? $likes['dis'] : 0;

                $Video->view = $viewCount;
                $Video->like = $like;
                $Video->dislike = $dis;
                $Video->save();
                return $Video;
            }
        } else {
            return null;
        }

    }

    public static function getVideoViews($video)
    {
        try {
            $client = new ClientRequest(['baseUrl' => self::baseUrlVideo]);
            $response = $client->get('', [
                'v' => $video
            ])->send();
            $content = $response->content;

            // просмотры
            $num = strripos($content, self::LABEL_COUNT);
            // текста нет
            if ($num === false) {
                return null;
            }

            $close_2 = '>';
            $close_1 = '"';
            $str_ = '';
            for ($i = $num; $i < $num + 5000; $i++) {
                if ($i > strlen($content)) {
                    break;
                }
                $cur = $content[$i];
                $next = $content[$i + 1];
                if ($cur == $close_1 && $next == $close_2) {
                    break;
                }

                $str_ .= $cur;

            }

            $count = utf8_decode($str_);
            $count = str_replace(self::LABEL_COUNT, "", $count);
            $count = str_replace('content=', "", $count);
            $count = str_replace('"', "", $count);
            $count = str_replace(' ', "", $count);


            if (ctype_digit($count)) {
                return intval($count);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function getVideoDis_Likes($video)
    {
        try {
            $client = new ClientRequest(['baseUrl' => self::baseUrlVideo]);
            $response = $client->get('', [
                'v' => $video
            ])->send();
            $content = $response->content;

            // лайки / дизлайки
            $num = strripos($content, self::LABEL_LIKE_DISLIKE);
            $brace = '}';
            $str_ = '';
            for ($i = $num; $i < $num + 5000; $i++) {
                if ($i > strlen($content)) {
                    break;
                }
                $cur = $content[$i];
                $next = $content[$i + 1];
                if ($cur == $brace && $next == $brace) {
                    break;
                }

                $str_ .= $cur;

            }
            $str_ .= $brace;

            $str_ = str_replace(self::LABEL_LIKE_DISLIKE, "", $str_);
            $array = json_decode($str_, true);

            $like_dis = $array['tooltip'];

            $like_dis = utf8_decode($like_dis);
            $like_dis = str_replace('"', "", $like_dis);
            $like_dis = str_replace(' ', "", $like_dis);

            $str = utf8_decode($like_dis);
            $str = str_replace("&nbsp;", "", $str);
            $str = str_replace("?", "", $str);

            $like_dis = explode('/', $str);

            if (count($like_dis) == 2 && is_int($like_dis[0]) && is_int($like_dis[1])) {
                $like = $like_dis[0];
                $dis = $like_dis[1];

                return [
                    'like' => $like,
                    'dis' => $dis
                ];
            } else {
                return null;
            }
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * @param static $video
     *
     * @return Video
     * */
    public static function getVideoParamsAPI($video)
    {
        $google_cull = UserGoogle::findValidUser();
        try {
            if ($google_cull) {
                $service = self::GoogleClient($google_cull);

                if (empty($video)) {
                    throw new UserException(\Yii::t('app', UserException::EMPTY_VIDIEO_PARAMS));
                }
                $queryParams = [
                    'id' => $video,
                    'maxResults' => 1
                ];

                $response = $service->videos->listVideos('snippet,contentDetails,status,statistics', $queryParams);

                $video_ret = null;
                foreach ($response->getItems() as $key => $val) {
                    $video_id = $val->getId();
                    $Video = Video::find()->where(['video' => $video_id])->one();

                    if (is_null($Video)) {
                        throw new UserException(\Yii::t('app', UserException::EMPTY_IN_DB));
                    }

                    // на всякий - переопределяем параметры канала и ид видео + название
                    $chanel = !is_null(($val->getSnippet()->getChannelId())) ?
                        ($val->getSnippet()->getChannelId()) : '';
                    $Video->chanel = $chanel;

                    $video_id = !is_null($val->getId()) ?
                        ($val->getId()) : '';
                    $Video->video = $video_id;

                    $title = !is_null($val->getSnippet()->getTitle()) ?
                        ($val->getSnippet()->getTitle()) : '';
                    $Video->title = $title;

                    $PublishedAt = !is_null($val->getSnippet()->getPublishedAt()) ?
                        $val->getSnippet()->getPublishedAt() : '';
                    $Video->publish_at = isset($PublishedAt)
                        ? strtotime($PublishedAt) : 0;

                    // ИЗОБРАЖЕНИЯ
                    $img_def = !is_null($val->getSnippet()->getThumbnails()->getDefault()) ?
                        $val->getSnippet()->getThumbnails()->getDefault()->url : '';
                    $Video->image_default = $img_def;

                    $img_Medium = !is_null($val->getSnippet()->getThumbnails()->getMedium()) ?
                        $val->getSnippet()->getThumbnails()->getMedium()->url : '';
                    $Video->image_medium = $img_Medium;

                    $img_High = !is_null($val->getSnippet()->getThumbnails()->getHigh()) ?
                        $val->getSnippet()->getThumbnails()->getHigh()->url : '';
                    $Video->image_high = $img_High;

                    $img_Standard = !is_null($val->getSnippet()->getThumbnails()->getStandard()) ?
                        $val->getSnippet()->getThumbnails()->getStandard()->url : '';
                    $Video->image_standard = $img_Standard;

                    $img_Maxres = !is_null($val->getSnippet()->getThumbnails()->getMaxres()) ?
                        $val->getSnippet()->getThumbnails()->getMaxres()->url : '';
                    $Video->image_maxres = $img_Maxres;

                    // СТАТИСТИКА
                    $commentCount = !is_null($val->getStatistics()->commentCount) ?
                        $val->getStatistics()->commentCount : 0;
                    $Video->comment = $commentCount;

                    $viewCount = !is_null($val->getStatistics()->viewCount) ?
                        $val->getStatistics()->viewCount : 0;
                    $Video->view = $viewCount;

                    $likeCount = !is_null($val->getStatistics()->likeCount) ?
                        $val->getStatistics()->likeCount : 0;
                    $Video->like = $likeCount;

                    $dislikeCount = !is_null($val->getStatistics()->dislikeCount) ?
                        $val->getStatistics()->dislikeCount : 0;
                    $Video->dislike = $dislikeCount;


                    // КАТЕГОРИЯ
                    $category = !is_null($val->getSnippet()->categoryId) ?
                        ($val->getSnippet()->categoryId) : YoutubeVideoCategory::CATEGORY_DEFAULT;
                    $Video->category_id = $category;

                    $Video->save();

                    $video_ret = $Video;
                    UserGoogle::addCount($google_cull);
                }

                if (is_null($video_ret)) {
                    throw new UserException(\Yii::t('app', UserException::EMPTY_VIDIEO_PARAMS));
                }
                return $video_ret;
            } else {
                \Yii::error('Вообще нет валидных ключей!', $category = UserGoogle::CATEGORY_GENERATION);
                return null;
            }
        } catch (\Google\Service\Exception $e) {
            UserGoogle::setInActive($google_cull);
            \Yii::error('users with email' . strval($google_cull->user) . ' has invalid key', $category = UserGoogle::CATEGORY_GENERATION);

            return self::getVideoParams($video);
        } // обрботка пустого видео - (пользователь заблочил видео)
        catch (UserException $e) {
            \Yii::error($e->getMessage(), $category = UserGoogle::CATEGORY_GENERATION);
            return -1;
        } catch (\Exception $e) {
            UserGoogle::setInActive($google_cull);
            \Yii::error('users with email' . strval($google_cull->user) . ' has invalid key', $category = UserGoogle::CATEGORY_GENERATION);
            return self::getVideoParams($video);
        }
    }

    public static function getVideoParamsFail($video)
    {
        return $Video = Video::find()->where(['video' => $video])->one();
    }


    /**
     * object Client
     * ```
     * @param UserGoogle $google
     * @return \Google_Service_YouTube $service
     */
    public static function GoogleClient($google)
    {
        $client = new Client();
        $client->setApplicationName(\Yii::$app->name);
        $client->setDeveloperKey($google->key);
        $service = new \Google_Service_YouTube($client);
        return $service;
    }

}