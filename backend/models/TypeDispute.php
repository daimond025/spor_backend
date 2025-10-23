<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%type_dispute}}".
 *
 * @property int $id
 * @property string $name
 * @property string $text
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Dispute[] $disputes
 */
class TypeDispute extends \yii\db\ActiveRecord
{
    const COMMENT = 'comment';
    const VIEW = 'view';
    const LIKE = 'like';
    const DISLIKE = 'dislike';

    // СТАТУС 1 - автивен 0 - неавтивен
    const STATUC_ACTIVE = 1;
    const STATUC_NOT_ACTIVE =0 ;

    const TYPE = [
        self::COMMENT,
        self::VIEW,
        self::LIKE,
        self::DISLIKE,
    ];

    const TYPE_LESS = 0;
    const TYPE_MORE = 1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%type_dispute}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'compare', 'text', 'created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at', 'status'], 'integer'],
            [['text'], 'string'],
            [['name'], 'string', 'max' => 255],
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
        return $this->hasMany(Dispute::className(), ['type_id' => 'id']);
    }

    /*
     * @return array
     * */
    static function getTypeDispute(){

        $type_disput = TypeDispute::find()->select('name')
            ->where(['status' => self::STATUC_ACTIVE])
            ->asArray()->all();
        $type = [];
        foreach ( $type_disput as $item)
        {
            if (isset($item['name'])){
                $type[] = $item['name'];
            }
        }
        return $type;
    }
}
