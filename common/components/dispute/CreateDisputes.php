<?php

namespace common\components\dispute;



use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\TypeDispute;
use backend\models\UserGoogle;
use backend\models\Video;
use common\components\dispute\struct\DisputStruct;
use common\components\exception\UserException;
use common\components\exception\UserRequestException;
use common\components\serviceEngine\ServiceEngine;
use common\components\video\youtube\VideoYoutube;
use yii\base\BaseObject;
use yii\base\Component;
use yii\base\ErrorException;
use yii\helpers\ArrayHelper;


class CreateDisputes
{
    protected $preProccesing;
    protected $types_disput;

    protected $type_list = [];

    public function __construct($config = [])
    {
        if (!empty($config)) {
            \Yii::configure($this, $config);
        }

        $serviceEngin = new ServiceEngine();
        $this->preProccesing = new PreProcessingCreateDisputs($serviceEngin);

        $this->init();
    }

    public function init()
    {
        $this->types_disput = TypeDispute::find()->asArray()->all();
        $this->formatedTypeDisput();
    }

    public function formatedTypeDisput(){
        $typeDisputs = TypeDispute::find()->asArray()->all();
        foreach ($typeDisputs as $item){
            $type = $item['name'];
            if ( isset($this->type_list[$type])){
                $add = [
                    'id' => $item['id'],
                    'text' => $item['text']
                ];

                $this->type_list[$type]=$add;

            }else{
                $add= [
                    'id' => $item['id'],
                    'text' => $item['text']
                ];
                $this->type_list[$type] =$add;
            }
        }

    }

    /**
     * @param string $video
     * @param DisputStruct $types
     * @param array $video_params
     * @throws UserException
     * @throws \yii\db\Exception
     * @throws \Exception
     */
    public function createDisputsByArraay($video, $types , $video_params){

        $video_static = VideoYoutube::getVideoParams($video);


//        $video_static = VideoYoutube::getVideoParamsAPI($video);

        // нет статистики для видео - просто не создаем
        if ($video_static === -1){
            \Yii::error('Вообще нет информации для видео ' . $video);
            return -1;
        }

        if (is_null($video_static)){
            \Yii::error('Вообще нет валиданых ключей для процедуры создания. Вызываем исключения!', $category= UserGoogle::CATEGORY_GENERATION);
            return -1;
//            throw new UserException();
        }

        $video_params = isset($video_params[$video]) ? $video_params[$video] : [];
        $chanel_id = ArrayHelper::getValue($video_params,'channel_id', '');
        $video_id = ArrayHelper::getValue($video_params,'video_id', '');
        $category_custom = ArrayHelper::getValue($video_params,'category_custom', Chanel::CAT_DEFAULT);

        foreach ($types as  $type){
            if ($type instanceof DisputStruct){

                $type_params = (isset($this->type_list[$type->type])) ?
                    $this->type_list[$type->type] : [];

                // заполняем изначальную структуру + вызов метода сохранения
                $disput_new = new Dispute();
                $disput_new->channel_id = $chanel_id;
                $disput_new->video_id = $video_id;
                $disput_new->video = $video;
                $disput_new->views = isset($video_static->view) ?$video_static->view : 0 ;
                $disput_new->type = $type->type;
                $disput_new->type_id = $type_params['id'];
                $disput_new->category_channel = $category_custom;

                $this->createDuspute($disput_new, $video_static);
                var_dump('создание '.$disput_new->dispute_id);
//                exit();
            }
        }
    }

    /**
     * @param Dispute $dispute
     * @param Video  $video
     * @return Dispute
     * @throws UserException
     * @throws \yii\db\Exception
     */
    public  function createDuspute(Dispute $dispute, Video $video)
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $this->preProccesing->run($dispute, $video);

            if (!$dispute->trySaveOrder()) {
                throw new ErrorException(
                    'Error save disput. Post: ' . json_encode(
                        $dispute->getAttributes(),
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    )
                );
            }
            $this->preProccesing->after($dispute);

        } catch (UserException $e) {
            $transaction->rollBack();
            \Yii::error(json_encode($e->getMessage()));
            throw new UserRequestException($e->getMessage());

        } catch (\Exception $e) {
            $transaction->rollBack();
            \Yii::error($e->getMessage());
            throw $e;
        }

        $transaction->commit();
    }
}
