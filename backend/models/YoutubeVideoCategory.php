<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%youtube_video_category}}".
 *
 * @property int $id
 * @property int|null $category_id
 * @property int|null $group_id
 * @property string $name
 */
class YoutubeVideoCategory extends \yii\db\ActiveRecord
{

    const CATEGORY_DEFAULT = 32;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%youtube_video_category}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category_id', 'group_id'], 'integer'],
            [['name'], 'required'],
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
            'category_id' => Yii::t('app', 'Category ID'),
            'group_id' => Yii::t('app', 'Group ID'),
            'name' => Yii::t('app', 'Name'),
        ];
    }
}
