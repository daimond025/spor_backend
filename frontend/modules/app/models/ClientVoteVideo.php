<?php

namespace frontend\modules\app\models;

use backend\models\Video;
use common\components\video\youtube\VideoYoutube;
use frontend\modules\app\ErrorHandlerApp;
use Yii;
use yii\base\Exception;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%client_vote_video}}".
 *
 * @property int $id
 * @property int $client_id
 * @property int $coins
 * @property int|null $coins_win
 * @property string $video_left
 * @property string $chanel_left
 * @property int|null $count_left
 * @property string $video_right
 * @property string $chanel_right
 * @property int|null $count_right
 * @property string $video_target
 * @property int $compare
 * @property string|null $type
 * @property int $status
 * @property int $created_at
 */
class ClientVoteVideo extends \yii\db\ActiveRecord
{
    const SCENARIO_VOTE = 'vote';
    const SCENARIO_HIDE = 'save';


    // TODO параметры за что голосуют большн/меньше
    const TYPE_LESS = 0;
    const TYPE_MORE = 1;
    const TYPE_AVALIABLE = [self::TYPE_LESS, self::TYPE_MORE];


    // TODO перевод
    const TRANSLATE_TYPE_LESS = 'Views of video "{video_target}" less than video "{video_compare}" !';
    const TRANSLATE_TYPE_MORE = 'Views of video "{video_target}" more than video "{video_compare}" !';

    // что сравниваем
    const TYPE_VIEW = 'view';

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%client_vote_video}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'video_left', 'video_right'], 'required'],
            [['client_id', 'coins', 'coins_win', 'count_left', 'count_right', 'status', 'created_at', 'compare'], 'integer'],

            [['video_left', 'chanel_left', 'video_right', 'chanel_right', 'video_target'], 'string', 'max' => 255],

            // валидация на количество монет + тип с
            [['coins'], 'checkEnoughCoins', 'message' => 'Not Enough Coins', 'on' => self::SCENARIO_VOTE],

            //валидация на наличии видео
            [['video_left', 'video_right', 'video_target'], 'checkExistVideo', 'message' => 'Not Enough Coins', 'on' => self::SCENARIO_VOTE],

            [['client_id', 'coins', 'compare', 'video_left', 'video_right'], 'required', 'on' => [self::SCENARIO_VOTE]],

            // вадидация для прятанья видео
//            [['video_left', 'video_right'], 'checkExistVideoHide', 'message' => 'Not Enough Coins', 'on' => self::SCENARIO_HIDE],
            [['client_id', 'video_left', 'video_right'], 'required', 'on' => [self::SCENARIO_HIDE]],

            [['type'], 'default', 'value' => self::TYPE_VIEW],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'client_id' => Yii::t('app', 'Client ID'),
            'coins' => Yii::t('app', 'Coins'),
            'coins_win' => Yii::t('app', 'Coins Win'),
            'video_left' => Yii::t('app', 'Video Left'),
            'chanel_left' => Yii::t('app', 'Chanel Left'),
            'count_left' => Yii::t('app', 'Count Left'),
            'video_right' => Yii::t('app', 'Video Right'),
            'chanel_right' => Yii::t('app', 'Chanel Right'),
            'count_right' => Yii::t('app', 'Count Right'),
            'video_target' => Yii::t('app', 'Video Target'),
            'compare' => Yii::t('app', 'Compare'),
            'type' => Yii::t('app', 'Type'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
        ];
    }

    /**
     * Gets query for [[Video]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideoLeft()
    {
        return $this->hasOne(Video::className(), ['video' => 'video_left']);
    }

    /**
     * Gets query for [[Video]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideoTarget()
    {
        return $this->hasOne(Video::className(), ['video' => 'video_target']);
    }

    /**
     * Gets query for [[Video]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideoRight()
    {
        return $this->hasOne(Video::className(), ['video' => 'video_right']);
    }


    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(ClientDisputes::className(), ['id' => 'client_id']);
    }


    // проверка того видео есть
    public function checkExistVideo()
    {
        $videos = Video::find()
            ->where(['in', 'video', [$this->video_left, $this->video_right]])
            ->all();


        if (count($videos) != 2) {
            $this->addError('coins', 'Not enounth v count');
        } else {
            $this->video_target = $this->video_left;
            foreach ($videos as $video) {
                if ($video->video == $this->video_left) {
                    $this->chanel_left = $video->chanel;
                } elseif ($video->video == $this->video_right) {
                    $this->chanel_right = $video->chanel;
                }
            }
        }
    }

    // проверка того видео есть для функции спрятать
    public function checkExistVideoHide()
    {
        $videos = Video::find()
            ->where(['in', 'video', [$this->video_left, $this->video_right]])
            ->all();


        if (count($videos) != 2) {
            $this->addError('coins', 'Not enounth v count');
        } else {
            foreach ($videos as $video) {
                if ($video->video == $this->video_left) {
                    $this->chanel_left = $video->chanel;
                } elseif ($video->video == $this->video_right) {
                    $this->chanel_right = $video->chanel;
                }
            }
        }
    }

    public function checkEnoughCoins()
    {
        $client = ClientDisputes::findOne([
            'id' => $this->client_id
        ]);

        if ($this->coins <= 0) {
            $this->addError('coins', 'Not negative coins');
        }

        $positive_diff = $client->coins - $this->coins;
        if ($positive_diff < 0) {
            $this->addError('coins', 'Not enounth coins');
        }

        if (!in_array((int)$this->compare, self::TYPE_AVALIABLE)) {
            $this->addError('coins', 'Not permision compare');
        }
    }

    // анализ кто выиград
    public function analisVideos()
    {
        $video_left = Video::find()
            ->where(['video' => $this->video_left])
            ->one();
        //  VideoYoutube::getVideoParams($this->video_left);
        $video_right = Video::find()
            ->where(['video' => $this->video_right])
            ->one();
        //VideoYoutube::getVideoParams($this->video_right);

        if (is_null($video_left) || is_null($video_right)) {
            throw new Exception();
        }
        $this->count_left = $video_left->{$this->type};
        $this->count_right = $video_right->{$this->type};


        $video_target = $video_right;
        $video_compare = $video_left;



        // если гососуем что целевой показаьтель меньше
        $win = false;

        if (($this->compare == self::TYPE_LESS) &&
            ($video_target->{$this->type} <= $video_compare->{$this->type})) {
            $win = true;
        } elseif (($this->compare == self::TYPE_MORE) &&
            ($video_target->{$this->type} >= $video_compare->{$this->type})) {
            $win = true;
        }

        return $win;
    }

    // функция сохранения данных
    public function safelySave()
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $client = ClientDisputes::findOne([
                'id' => $this->client_id
            ]);

            // перед определением - вычтем
            $client->coins -= $this->coins;

            $win = $this->analisVideos();
            if ($win) {
                $this->coins_win = 2 * (int)$this->coins;

                $this->status = ClientVoteDispute::STATUS_WIN_TAKEN;
                $client->coins += $this->coins_win;

            } else {
                $this->coins_win = 0;
                $this->status = ClientVoteDispute::STATUS_LOST_TAKEN;
            }

            $client->save();
            $this->save();

            $transaction->commit();

            $paramClient = [
                'coins' => $client->coins,
                'win' => $win ? 1 : 0,
                'videoLeft' => $this->count_left,
                'videoRight' => $this->count_right,
            ];
            return [ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, $paramClient];

        } catch (\Exception $e) {
            $transaction->rollBack();
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr, 0];
        }
    }


}
