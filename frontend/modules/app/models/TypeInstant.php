<?php

namespace frontend\modules\app\models;

use Yii;

/**
 * This is the model class for table "{{%type_instant}}".
 *
 * @property int $id
 * @property string|null $name
 * @property string $text
 * @property int $status
 */
class TypeInstant extends \yii\db\ActiveRecord
{
    const STATUC_ACTIVE = 1;
    const STATUC_NOT_ACTIVE =0 ;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%type_instant}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['text', 'status'], 'required'],
            [['status'], 'integer'],
            [['name', 'text'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'text' => Yii::t('app', 'Text'),
            'status' => Yii::t('app', 'Status'),
        ];
    }

    public function getActiveType(){
         return self::find()
             ->where(['status' => self::STATUC_ACTIVE])
             ->asArray()->all();
    }


}