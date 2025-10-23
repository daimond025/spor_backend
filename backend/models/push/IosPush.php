<?php

namespace backend\models\push;


use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "tbl_ios_push".
 *
 * @property int $id
 * @property string|null $device
 * @property string|null $ios
 * @property string $token
 * @property int $updated_at
 * @property int $created_at
 */
class IosPush extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%ios_push}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['token'], 'required'],
            [['updated_at', 'created_at'], 'integer'],
            [['device', 'ios', 'token'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'device' => 'Device',
            'ios' => 'Ios',
            'token' => 'Token',
            'updated_at' => 'Updated At',
            'created_at' => 'Created At',
        ];
    }
}