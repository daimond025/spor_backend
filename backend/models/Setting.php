<?php

namespace backend\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%setting}}".
 *
 * @property int $id
 * @property string $name
 * @property int $value
 * @property int $created_at
 * @property int $updated_at
 */
class Setting extends \yii\db\ActiveRecord
{
    const duration_save = 60 * 60;
    const Youtube_count = 'count_youtube';
    const Youtube_count_value = 50;
    const vote_end_youtube = 'vote_end_youtube';
    const count_dispute = 'count_dispute';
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
        return '{{%setting}}';
    }

    /**
     * {@inheritdoc}s
     */
    public function rules()
    {
        return [
            [['name', 'value'], 'required'],
            [['name'], 'string'],
            [[ 'value'], 'double'],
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
            'value' => Yii::t('app', 'Value'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    // веширование данных настроек
    public static function getCacheValue($name){
        $cache = Yii::$app->cache;

        $value= $cache->get($name);
        if ($value === false) {
            //Если $categories нет в кэше, вычисляем заново
            $setting= self::find()->where([
                'name' => $name
            ])->one();

            $value = $setting->value;
            // Сохраняем значение $categories в кэше по ключу. Данные можно получить в следующий раз.
            $cache->set($name, $value);
        }

        return $value;
    }

    public static function getValue($name){
        $setting= self::find()->where([
            'name' => $name
        ])->one();
        return $setting->value;
    }

    public static function setValue($name, $value){
        $setting= self::find()->where([
            'name' => $name
        ])->one();

        $setting->value = $value;
        $setting->save();
    }
}
