<?php

namespace backend\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%user_google}}".
 *
 * @property int $id
 * @property string|null $user
 * @property string $password
 * @property string $email_confirm
 * @property string $key
 * @property int $status
 * @property int $count
 * @property int $created_at
 * @property int $updated_at
 */
class UserGoogle extends \yii\db\ActiveRecord
{
    const CATEGORY_ANALIS= 'analis disputes';
    const CATEGORY_GENERATION = 'generator disputes';
    const CATEGORY_PLAYLISTS = 'playLists_update';
    const CATEGORY_TREND = 'playLists_trend';
    const STATUS_INACTIVE = 10;
    const STATUS_ACTIVE = 0;
    const STATUSES =  [
        UserGoogle::STATUS_ACTIVE=> "Активно",
        UserGoogle::STATUS_INACTIVE=>"Не активно"
    ];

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
        return '{{%user_google}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['key', 'user'], 'required'],
            [['status', 'count', 'created_at', 'updated_at'], 'integer'],
            [['user', 'key', 'password', 'email_confirm'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user' => Yii::t('app', 'User'),
            'key' => Yii::t('app', 'Key'),
            'status' => Yii::t('app', 'Status'),
            'count' => Yii::t('app', 'Count'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    public static function findValidUser()
    {
        $user_google = self::find()->where(['status' => UserGoogle::STATUS_ACTIVE])->all();
        if (count($user_google) == 0){
            return null;
        }
        shuffle($user_google);
        $user_google_ret = reset($user_google);
        return $user_google_ret;
//        return  self::find()->where(['status' => UserGoogle::STATUS_ACTIVE])->one();
    }

    public static function findAllValidUsers()
    {
        return  self::find()->where(['status' => UserGoogle::STATUS_ACTIVE])->all();
    }

    /**
     * @param UserGoogle $google
     */
    public static function setInActive($google)
    {
        $google->status = UserGoogle::STATUS_INACTIVE;
        $google->save();
    }

    /**
     * @param UserGoogle $google
     */
    public static function addCount($google)
    {
        $google->count  += 1;
        $google->save();
    }


    // установка всех ключей валидными - перед их проверкой
    public static function setAvailibleKey()
    {
        self::updateAll([
            'status' => self::STATUS_ACTIVE,
            'count' => 0
        ]);
        return  self::find()->where(['status' => UserGoogle::STATUS_ACTIVE])->all();
    }

    public function afterFind()
    {
//        $this->count =   $this->count +  1;
//        $this->update();
        parent::afterFind();
    }


}
