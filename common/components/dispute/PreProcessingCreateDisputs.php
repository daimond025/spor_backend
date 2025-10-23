<?php
namespace common\components\dispute;


use backend\models\Dispute;
use backend\models\Setting;
use backend\models\Video;
use common\components\serviceEngine\ServiceEngine;

class PreProcessingCreateDisputs
{
    /** @var ServiceEngine */
    protected $serviceEngine;
    public function __construct( ServiceEngine $serviceEngine)
    {
        $this->serviceEngine = $serviceEngine;
    }

    // первоначальная инициализация  (случайные значенияи )
    public function run(Dispute &$dispute, Video $video)
    {
        // установка id
        Dispute::setMaxId($dispute);

        // установка времени
        Dispute::setPeriod($dispute, $video);
        Dispute::setStatus($dispute);
    }

    public function after(Dispute $dispute)
    {
        $this->saveToRedis($dispute);
        $this->saveDisputeOnline($dispute);

        // отправка сообщания на слуюжбу неаблюдения
        $this->sendToEnergy($dispute);

        // уникальный номер диспута - сохраняем в настройках
        Setting::setValue(Setting::count_dispute, $dispute->dispute_id);

    }
    public function saveDisputeOnline(Dispute $dispute){
        $key = implode('#', [$dispute->video,$dispute->type]);
        \Yii::$app->disputes_item->executeCommand('set', [$key, $dispute->dispute_id]);


    }
    public function saveToRedis(Dispute $dispute){
        $disputs_params =  Dispute::find()
            ->alias('d')
            ->with(['types','status'])
            ->where(['d.id' => $dispute->id])
            ->asArray()
            ->one();

        if (isset($disputs_params['types'])){
            $disputs_params['type'] = $disputs_params['types'];
            unset($disputs_params['types']);
        }

        $disputs_params = serialize($disputs_params);

        \Yii::$app->disputes_list->executeCommand('hset', [Dispute::main_key, $dispute->dispute_id, $disputs_params]);

    }

    // функция рассчитывающая количяество 10/20 минут споров от общего окличество
    public static function needShortDispute(){
        $dispute_count = Dispute::find()->count();
        if ($dispute_count == 0){
            $dispute_count = 1;
        }
        $short_count = Dispute::find()->andWhere(['in', 'duration', [Dispute::mitute_10, Dispute::mitute_20]])->count();

        if (round($short_count/$dispute_count,5) < Dispute::part_short_long){
            return true;
        }else{
            return false;
        }
    }


    public function sendToEnergy($dispute){
        $this->serviceEngine->newDisputeAuto($dispute);
    }
}