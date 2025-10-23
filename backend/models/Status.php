<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%status}}".
 *
 * @property int $id
 * @property int $status_id
 * @property string|null $status_name
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Dispute[] $disputes
 */
class Status extends \yii\db\ActiveRecord
{

    const STATUS_CREATE= 1;
    const STATUS_ACTIVE= 2;
    const STATUS_VOTE_END= 3;
    const STATUS_VOTE_ANALIS= 4;
    const STATUS_CLOSED= 5;
    const STATUS_CLOSED_FORSE= 6;

    const ACTIVES = [self::STATUS_ACTIVE];
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%status}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status_id', 'created_at', 'updated_at'], 'required'],
            [['status_id', 'created_at', 'updated_at'], 'integer'],
            [['status_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'status_id' => Yii::t('app', 'Status ID'),
            'status_name' => Yii::t('app', 'Status Name'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[Disputes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisputes()
    {
        return $this->hasMany(Dispute::className(), ['status_id' => 'status_id']);
    }
}
