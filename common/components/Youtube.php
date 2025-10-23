<?php
namespace common\components;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Status;
use backend\models\UserGoogle;
use backend\models\Video;
use backend\models\YoutubeVideoCategory;
use Google\Client;
use yii\base\Component;
use yii\base\Model;
use yii\console\Exception;
use yii\db\Query;


class Youtube extends Component
{

    const BAD_API_KEY = 400;
    const NOT_FOUND = 404;
    const NOT_QUOTA = 403;

    public function __construct($config = [])
    {

        parent::__construct($config);
    }

    public function init()
    {
        parent::init();

    }

    // обновление инофрмации по видео
    public function UpdateVideos()
    {
        print('Процесс обнолления видео' . '\n');
        $googles = UserGoogle::findAllValidUsers();
        $google_cull = null;
        try {
            if (count($googles) != 0) {
                $query = (new Query())
                    ->from('tbl_chanel')
                    ->select('last_video')
                    ->where(['status_update' => Chanel::STATUS_OLD]);

                $google_cull = $googles[array_rand($googles,1)];
                $service = self::GoogleClient($google_cull);

                foreach ($query->batch(45) as $chanels) {

                    $videosIds = [];
                    foreach ($chanels as $key => $val){
                        if(isset($val['last_video'])){
                            $last_video = str_replace("\n", '',$val['last_video'] );
                            $videosIds[] = $last_video;
                        }
                    }

                    $videosIdsStr = implode(',',$videosIds);

                    $queryParams = [
                        'id' => $videosIdsStr,
                        'maxResults' => 50
                    ];

                    $response = $service->videos->listVideos('snippet,contentDetails,status,statistics', $queryParams);

                    foreach ($response->getItems() as $key => $val) {
                        $video_id = $val->getId();
                        $Video = Video::find()->where(['video' =>$video_id ])->one();

                        if (is_null($Video)){
                            $Video = new Video();
                        }

                        // на всякий - переопределяем параметры канала и ид видео + название
                        $chanel = !is_null(($val->getSnippet()->getChannelId())) ?
                            ($val->getSnippet()->getChannelId()) : '';
                        $Video->chanel =$chanel;

                        $video_id = !is_null($val->getId()) ?
                            ($val->getId()) : '';
                        $Video->video =$video_id;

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

                        $img_Medium= !is_null($val->getSnippet()->getThumbnails()->getMedium()) ?
                            $val->getSnippet()->getThumbnails()->getMedium()->url : '';
                        $Video->image_medium = $img_Medium;

                        $img_High= !is_null($val->getSnippet()->getThumbnails()->getHigh()) ?
                            $val->getSnippet()->getThumbnails()->getHigh()->url : '';
                        $Video->image_high = $img_High;

                        $img_Standard= !is_null($val->getSnippet()->getThumbnails()->getStandard()) ?
                            $val->getSnippet()->getThumbnails()->getStandard()->url : '';
                        $Video->image_standard = $img_Standard;

                        $img_Maxres= !is_null($val->getSnippet()->getThumbnails()->getMaxres()) ?
                            $val->getSnippet()->getThumbnails()->getMaxres()->url : '';
                        $Video->image_maxres = $img_Maxres;

                        // СТАТИСТИКА
                        $commentCount= !is_null($val->getStatistics()->commentCount) ?
                            $val->getStatistics()->commentCount : 0;
                        $Video->comment = $commentCount;

                        $viewCount= !is_null($val->getStatistics()->viewCount) ?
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

                        // связываем с таблицей Chanel
                        $chanel = Chanel::findOne(['last_video'=> $video_id]);
                        if ($chanel){
                            $chanel->video_id = $Video->id;
                            $chanel->save();
                        }
                        UserGoogle::addCount($google_cull);
                    }
                }
                return true;
            }
            else
            {
                \Yii::error(' UpdateVideo. No users with key valid', $category= UserGoogle::CATEGORY_PLAYLISTS);
                return false;
            }
        }
        catch (\Exception $e){
            UserGoogle::setInActive($google_cull);
            \Yii::error('UpdateVideo. Users with email' . strval($google_cull->user) . ' has invalid key', $category= UserGoogle::CATEGORY_PLAYLISTS);
            return $this->UpdateVideos();
        }
    }


    //    обноавление информации о плейлистах + проверка валидщации ключей
    public function UpdatePlayLists($first = true )
    {
        print('Процесс обнолления плейлистов' . '\n');
        if ($first){
            Chanel::updateAll(['status_update' => Chanel::STATUS_OLD]);
            $googles = UserGoogle::setAvailibleKey();
        }else{
            $googles = UserGoogle::findAllValidUsers();
        }

        $google_cull = null;
        try {

            if (count($googles) != 0)
            {
                $chanels =  Chanel::find()->where(['status_update' => Chanel::STATUS_OLD ])
                    ->orderBy(['view' => SORT_ASC])->all();

                $i = 0;

                // TODO TMP
//                $chanels = Chanel::find()->where(['channel_id' => 'UCA0Xum6Bxx-rhmrog1A1ISQ'])
//                    ->orderBy(['view' => SORT_ASC])->all();

                foreach ($chanels as $chanel) {


                    $google_select = (int)($i) % (count($googles));

                    $google_cull = $googles[$google_select];

                    $service = self::GoogleClient($google_cull);

                    $response = $service->channels->listChannels('id,snippet, statistics', $options = [
                            'maxResults' => 1,
                            'id' => $chanel->channel_id
                    ]);

                    foreach ($response->getItems() as $key => $val) {
                        $chanel->subs = ($val->getStatistics()->getSubscriberCount()) ?
                            $val->getStatistics()->getSubscriberCount() : 0;
                        $chanel->video = ($val->getStatistics()->getVideoCount()) ?
                            $val->getStatistics()->getVideoCount() : 0;
                        $chanel->view = ($val->getStatistics()->getViewCount()) ?
                            $val->getStatistics()->getViewCount() : 0;

                        $thumbnails_default = $val->getSnippet()->getThumbnails()->getHigh()->url;
                        $chanel->thumbnails_default = isset($thumbnails_default)
                            ? $thumbnails_default : '';
                    }

                    $queryParams = [
                        'playlistId' => $chanel->playlist_id,
                        'maxResults' => 1
                    ];
                    $response = $service->playlistItems->listPlaylistItems('id,snippet,contentDetails,status', $queryParams);


                    foreach ($response->getItems() as $key => $val) {
                        // параметры канала
                        $chanel->channel_id = ($val->getSnippet()->getChannelId())
                            ? $val->getSnippet()->getChannelId() : '';

                        //  параметры видео
                        $last_video = $val->getContentDetails()->getVideoId();
                        $chanel->last_video = isset($last_video)
                            ? $last_video : '';

                        $publish = $val->getContentDetails()->getVideoPublishedAt();
                        $chanel->publish = isset($publish)
                            ? strtotime($publish) : 0;
                    }

                    $chanel->status_update = Chanel::STATUS_UPDATE;
                    $chanel->update();

                    // обновление количества запросов
                    UserGoogle::addCount($google_cull);

                    $i += 1;
                }

                // обнудение параметры обновления - для следующей итерации
                Chanel::updateAll(['status_update' => Chanel::STATUS_OLD]);
                return true;
            }
            else{
                \Yii::error('No users with key valid',  $category= UserGoogle::CATEGORY_PLAYLISTS);
                return false;
            }

        }
        catch (\Google\Service\Exception $e)
        {
            // что-то не нашли
            if ($e->getCode() === self::NOT_FOUND){
                $chanel->status_update = Chanel::STATUS_UPDATE;
                $chanel->update();
            }// закончилась квота
            elseif ($e->getCode() === self::NOT_QUOTA) {
                UserGoogle::setInActive($google_cull);
                \Yii::error('users with email' . strval($google_cull->user) . ' has invalid key', $category = UserGoogle::CATEGORY_PLAYLISTS);

            }
            return $this->UpdatePlayLists(false);

        }
        catch (\Exception $e){

            UserGoogle::setInActive($google_cull);
            \Yii::error('users with email' . strval($google_cull->user) . ' has invalid key', $category= UserGoogle::CATEGORY_PLAYLISTS);
            return  $this->UpdatePlayLists(false);
        }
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