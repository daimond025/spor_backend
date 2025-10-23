<?php

namespace common\components\dispute\struct;

//use yii\base\Object;

class DisputStruct
{
    public $type;
    public $compare;

    public function __construct( $type)
    {
         $this->type = $type;
    }
}