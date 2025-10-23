<?php
namespace console\controllers;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Setting;
use backend\models\TypeDispute;
use backend\models\Video;
use common\components\Cartesian;
use common\components\dispute\AnalisDispute;
use common\components\dispute\CreateDisputes;
use common\components\dispute\struct\DisputStruct;
use common\components\disputeQueue\DisputeUpdateEvent;
use common\components\exception\UserException;
use common\components\ProcessDisputes;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;

class UpdateController extends \yii\console\Controller
{
    protected $preProccesingCreateDispute;
    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->preProccesingCreateDispute = new  CreateDisputes();
    }

    /*
     *
     * */
    public function actionPlaylists()
    {
        $result_update = \Yii::$app->youtube->UpdatePlayLists(true);
        if ($result_update){
            \Yii::$app->youtube->UpdateVideos();
        }

        // ADD COINS
        \Yii::$app->clientComponent->addUserCoins();

    }

    // комманда запуска создания споров - массовое создание
    public function actionCreate()
    {
//        $data['task'] = 'create Task';
//        $data['rezult'] = 2;
//        return $this->JSON($data);

        $active_disputs = \Yii::$app->disputes_item->executeCommand('keys', array('*'));
//        $disputes =  \Yii::$app->disputes_list->executeCommand('hgetall', [Dispute::main_key]);

        // todo  - функция - вычилсяет какие типы споров на каких видео активны / общие типы споров
        $list_disputs =  $this->getAvailibleDisputs();


        $list_all = isset($list_disputs['all']) ? $list_disputs['all'] : [];
        $diffs  = array_diff(array_keys($list_all), $active_disputs);

        $video_params = isset($list_disputs['video_params']) ? $list_disputs['video_params'] : [];


        $consider = [];
        // групировка по вивдео (для одного видео)
        foreach ($diffs as $key => $item)
        {
            $params = explode('#', $item);
            if (count($params) == 2){
                $video_id = $params[0];
                $typeName = $params[1];

                if (isset($consider[$video_id]) && is_array($consider[$video_id])){
                    $add_struct = \Yii::createObject(DisputStruct::class, [$typeName]);
                    $consider[$video_id][] = $add_struct;

                }else{
                    $add_struct = \Yii::createObject(DisputStruct::class, [$typeName]);
                    $consider[$video_id] = [];
                    $consider[$video_id] = [$add_struct];
                }
            }
        }

        $data['task'] = 'create Task';
        try {
            foreach ($consider as $video_id => $item) {
                $this->preProccesingCreateDispute->createDisputsByArraay($video_id, $item, $video_params);
            }
            $data['rezult'] = 1;
        } catch (\Exception $e) {
            endGoogleKey();
            $data['rezult'] = 0;

        }
        $this->JSON($data);

    }
    public function getAvailibleDisputs()
    {
        $type = TypeDispute::getTypeDispute();

        $limit = Setting::find()->select('value')->where(['name' =>  Setting::Youtube_count])->one();

        $videos_channel  = Chanel::find()->select('channel_id,last_video,video_id,category_custom')
            ->orderBy(['publish' => SORT_DESC])
            ->limit($limit->value)
            ->asArray()->all();

        // TODO TMP - времянка
        $videos  = Video::find()->select('chanel as channel_id, video as last_video, id as video_id, category_id as category_custom')
            ->orderBy(['publish_at' => SORT_DESC])
            ->limit($limit->value)
            ->asArray()->all();
        $videos = Video::convertChannelVideoCat($videos);
        $videos = array_merge($videos_channel,$videos );


        $video_params = [];
        $videos_arr = [];
        foreach ( $videos as $item)
        {
            if (isset($item['channel_id']) && isset($item['last_video'])){
                $channel_id = ArrayHelper::getValue($item,'channel_id', '' ); // $item['channel_id'];
                $last_video = ArrayHelper::getValue($item,'last_video', '' );  // $item['last_video'];
                $video_id =   ArrayHelper::getValue($item,'video_id', '' );  //  $item['video_id'];
                $category = ArrayHelper::getValue($item,'category_custom', Chanel::CAT_DEFAULT );

                // параметры видео
                if (!isset($video_params[$last_video])){
                    $video_params[$last_video] = $item;
                    $videos_arr[]['video'] = $item['last_video'];
                }
            }
        }


        $videosSet = [
            'video' => $videos_arr,
            'type' => $type,
        ];

        // возвращаем все вместе и по группирование по video
        $return = [];
        foreach (Cartesian::build($videosSet) as $items)
        {
            $videoName = '';
            $typeName = '';
            // формируем массивд с ключам
            foreach ($items as $item)
            {
                if (is_string($item) && in_array($item, TypeDispute::TYPE) ){
                    $typeName = $item;
                }
                elseif (is_array($item) && (isset($item['video']))){
                    $videoName = $item['video'];
                }
            }

            if (!empty($videoName) && !empty($typeName))
            {
                $key = implode('#', [$videoName,$typeName]);
                $return[$key] = [$videoName,$typeName];
            }
        }

        return [
            'all' => $return,
            'video_params' => $video_params,
        ];

    }


    // команда уничтожение зависших диспутов
    public function actionCorrect(){

        $correct = \Yii::createObject(AnalisDispute::class, []);
        $correct->correctDisputes();
        $correct->correctVoteDisputes();

    }
    // команда для остановки всех диспутов
    public function actionStop(){
       $disputes =  \Yii::$app->disputes_list->executeCommand('hgetall', [Dispute::main_key]);

       foreach ($disputes as  $dispute){
           $check_is_int = intval($dispute);
           if ($check_is_int === 0){
               $dispute = unserialize($dispute);

               if (isset($dispute['dispute_id'] )){
                   ProcessDisputes::stopDisputes($dispute);
               }
           }
       }
    }

    public function JSON($data)
    {
        echo json_encode($data);
    }


}
