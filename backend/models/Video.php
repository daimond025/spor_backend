<?php

namespace backend\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "{{%video}}".
 *
 * @property int $id
 * @property string|null $chanel
 * @property string|null $video
 * @property string|null $title
 * @property int|null $comment
 * @property int|null $view
 * @property int|null $like
 * @property int|null $dislike
 * @property string|null $image_default
 * @property string|null $image_medium
 * @property string|null $image_high
 * @property string|null $image_standard
 * @property string|null $image_maxres
 * @property string|null $description
 * @property int $publish_at
 * @property int $category_id
 * @property string|null $source
 * @property int $created_at
 * @property int $updated_at
 */
class Video extends \yii\db\ActiveRecord
{

    const CAT_CHILD = [15,20,27 , 28, 31, 37 ];
    const CAT_INTERV = [22, 26, 29, 35 ];
    const CAT_AUTO = [2];
    const CAT_SHOW = [1, 10, 18, 19,  21, 23, 24,  25,30 , 32, 33 , 34, 36 ];
    const CAT_SPORT = [17, ];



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
        return '{{%video}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['chanel',  'video', 'publish_at'], 'required'],
            [['comment', 'view', 'like', 'dislike', 'publish_at', 'category_id', 'created_at', 'updated_at'], 'integer'],
            [['chanel', 'video', 'title', 'image_default', 'image_medium', 'image_high', 'image_standard', 'image_maxres', 'description', 'source'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'chanel' => Yii::t('app', 'Chanel'),
            'video' => Yii::t('app', 'Video'),
            'title' => Yii::t('app', 'Title'),
            'comment' => Yii::t('app', 'Comment'),
            'view' => Yii::t('app', 'View'),
            'like' => Yii::t('app', 'Like'),
            'dislike' => Yii::t('app', 'Dislike'),
            'image_default' => Yii::t('app', 'Image Default'),
            'image_medium' => Yii::t('app', 'Image Medium'),
            'image_high' => Yii::t('app', 'Image High'),
            'image_standard' => Yii::t('app', 'Image Standard'),
            'image_maxres' => Yii::t('app', 'Image Maxres'),
            'description' => Yii::t('app', 'Description'),
            'publish_at' => Yii::t('app', 'Publish At'),
            'category_id' => Yii::t('app', 'Category Id'),
            'source' => Yii::t('app', 'Source'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    public function getChannel()
    {
        return $this->hasOne(Chanel::class, ['channel_id' => 'chanel']);
    }

    public function getCategory()
    {
        return $this->hasOne(YoutubeVideoCategory::class, ['category_id' => 'category_id']);
    }

    public static function getVideoByVideo($video, $name = null)
    {
        $video =  self::findOne(['video' => $video ]);
       if (is_null($video) && is_null($name)){
           return null;
       }
       return isset($video->{$name}) ? $video->{$name} : '';
    }


    /** getFormatedPrase disputePublishAt
     * @param integer $publish_at
     * @return string
     */
    public static function getPrasePublishAt($publish_at){
        $text = "";
        $now = time();

        $diff_min = floor((time() - $publish_at) / 60);
        $diff_hour = floor((time() - $publish_at) / (60 * 60));
        $diff_day = floor((time() - $publish_at) / (60 * 60 * 24));
        if ($diff_min >= 0 && $diff_min <= 59 ){
            $text= \Yii::t('app', '{minute} minute ago', [
                'minute' => $diff_min
            ]);
        }elseif ($diff_hour >= 1 && $diff_hour <= 23){
            $text= \Yii::t('app', '{hour} hour ago', [
                'hour' => $diff_hour
            ]);
        }else{
            $text= \Yii::t('app', '{day} days ago', [
                'day' => $diff_day
            ]);
        }
        return $text;
    }

    public static function findCategoryVideo($videname){
        $video = Video::find()
            ->andWhere(['video' => $videname])
            ->one();

        return $video->channel->category_custom;
    }

    public static function convertChannelVideoCat($videos = [])
    {
        for ($i = 0; $i < count($videos); $i++){
            $category = ArrayHelper::getValue($videos[$i],'category_custom', Chanel::CAT_DEFAULT );
            switch ($category) {
                case in_array($category, self::CAT_CHILD):
                    $videos[$i]['category_custom'] = Chanel::CAT_CHILD;
                    break;
                case in_array($category, self::CAT_INTERV):
                    $videos[$i]['category_custom'] = Chanel::CAT_INTERV;
                    break;
                case in_array($category, self::CAT_AUTO):
                    $videos[$i]['category_custom'] = Chanel::CAT_AUTO;
                    break;
                case in_array($category, self::CAT_SHOW):
                    $videos[$i]['category_custom'] = Chanel::CAT_SHOW;
                    break;
                case in_array($category, self::CAT_SPORT):
                    $videos[$i]['category_custom'] = Chanel::CAT_SPORT;
                    break;
                default:
                    $videos[$i]['category_custom'] = Chanel::CAT_DEFAULT;
            }
        }
        return $videos;
    }
}
