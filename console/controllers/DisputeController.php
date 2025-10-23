<?php
namespace console\controllers;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Setting;
use backend\models\TypeDispute;
use common\components\Cartesian;
use common\components\dispute\AnalisDispute;
use common\components\dispute\CreateDisputes;
use common\components\dispute\struct\DisputStruct;
use common\components\disputeQueue\DisputeUpdateEvent;
use common\components\exception\UserException;
use common\components\ProcessDisputes;

class DisputeController extends \yii\console\Controller
{
    public $dispute_id;

    protected $preProccesingAnalisDispute;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->preProccesingAnalisDispute = new  AnalisDispute();
    }


    public function options($actionID)
    {
        return ['dispute_id'];
    }

    public function optionAliases()
    {
        return ['d' => 'dispute_id'];
    }

    /**
     * php yii dispute/analis -d=1414
     * */
    public function actionAnalis()
    {
        $data['task'] = 'vote analis';
        if (intval($this->dispute_id) !== 0){
            $data['rezult'] = $this->preProccesingAnalisDispute->analisVote(intval($this->dispute_id));
        }else{
            $data['rezult'] = 0;
        }
        $this->JSON($data);
    }

    public function JSON($data)
    {
        echo json_encode($data);
    }
}