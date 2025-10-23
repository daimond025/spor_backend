<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "{{%chanel}}".
 *
 * @property int $id
 * @property string $channel_name
 * @property string $title
 * @property string $description
 * @property string $thumbnails_default
 * @property string $channel_id
 * @property int $subs
 * @property string $video
 * @property int $video_id
 * @property string $view
 * @property string|null $playlist_id
 * @property string|null $last_video
 * @property string $publish
 * @property string $source
 * @property string $status_update
 * @property int $top
 * @property int $category_custom
 * @property int $created_at
 * @property int $updated_at
 */
class Chanel extends ActiveRecord
{
    const STATUS_UPDATE= 1;
    const STATUS_OLD = 0;

    //    TOP
    const TOP = 1;
    const TOP_NOT = 0;

    // количество на показ
    const TOP_SHOW = 3;
    const CAT_VIDEO = 1;

    //    CATEGORY
    const CAT_DEFAULT = 0;
    const CAT_CHILD = 1;
    const CAT_INTERV = 2;
    const CAT_AUTO = 3;
    const CAT_SHOW = 4;
    const CAT_SPORT = 5;
    const CAT_TOP = 6;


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
        return '{{%chanel}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['channel_name', 'channel_id', 'source'], 'required'],
            [['created_at', 'updated_at', 'subs', 'publish', 'video_id', 'top', 'category_custom'], 'integer'],
            [['status_update'], 'safe'],
            [['channel_name', 'channel_id', 'playlist_id', 'last_video', 'source', 'thumbnails_default'], 'string', 'max' => 255],
            [['channel_name'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'channel_name' => Yii::t('app', 'Channel Name'),
            'channel_id' => Yii::t('app', 'Channel ID'),
            'subs' => Yii::t('app', 'Subs'),
            'playlist_id' => Yii::t('app', 'Playlist ID'),
            'last_video' => Yii::t('app', 'Last Video'),
            'source' => Yii::t('app', 'Source'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    public function getChanel()
    {
        return $this->hasOne(Video::class, ['channel' => 'channel_id']);
    }

    public function afterFind()
    {
        parent::afterFind();
        $this->view = (int)$this->view;

    }
}
