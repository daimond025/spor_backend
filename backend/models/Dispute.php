<?php

namespace backend\models;

use backend\models\vote\ClientVoteCategory;
use common\components\dispute\PreProcessingCreateDisputs;
use common\components\exception\UserException;
use common\components\video\youtube\VideoYoutube;
use frontend\modules\app\ErrorHandlerApp;
use frontend\modules\app\models\ClientVoteDispute;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "{{%dispute}}".
 *
 * @property int $id
 * @property int $dispute_id
 * @property int $channel_id
 * @property int $video_id
 * @property string $video
 * @property string $views
 * @property string $type
 * @property string $compare
 * @property int $type_id
 * @property int $status_id
 * @property int|null $count  // значение целевое
 * @property int|null $count_init // значение самое новое
 * @property int $duration // в секундах - сколько будут спор
 * @property int $category_id // категория видео
 * @property int $category_channel // категория канала
 * @property int $time_end_vote // время окончания голосовнаия за спор
 * @property int $time_end // время окончания спора - анализ резулльтатов
 * @property int $created_at
 * @property int $updated_at

 */
class Dispute extends \yii\db\ActiveRecord
{

    // TODO количество записей
    const INDEPENDED_COUNT = 5;
    const INTEREST_COUNT = 5;
    const HIDE_COUNT = 2;

    // основной ключ по которому дежит - это
    const main_key = 'Youtube';

    // граница коротких/длинных видео
    const part_short_long = 0.85;

    // коэффициент корректирующий целевое значение
    const coef_correct_target = 0.9987;

    // увеличиваем  целевого значения по умолчанию
    const coef_default_add = 1000;


    // время
    const mitute_10 = 10 * 60;
    const mitute_20 = 20 * 60;
    const mitute_30 = 30 * 60;
    const mitute_40 = 40 * 60;
    const mitute_50 = 50 * 60;
    const mitute_60 = 60 * 60;

    const duration_short = [
        self::mitute_10,
        self::mitute_20,
    ];
    const duration_long = [
        self::mitute_30,
        self::mitute_40,
        self::mitute_50,
        self::mitute_60,
    ];


    # показывать диспуты больше 60 сек
    const threshold_vote = 3 * 60;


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
        return '{{%dispute}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dispute_id', 'channel_id','type_id', 'status_id', 'duration', 'time_end_vote', 'time_end'], 'required'],
            [['type_id', 'status_id', 'count', 'duration', 'time_end_vote', 'time_end', 'category_channel', ], 'integer'],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => Status::className(), 'targetAttribute' => ['status_id' => 'status_id']],
            [['type_id'], 'exist', 'skipOnError' => true, 'targetClass' => TypeDispute::className(), 'targetAttribute' => ['type_id' => 'id']],
            [['video'], 'exist', 'skipOnError' => true, 'targetClass' => Video::className(), 'targetAttribute' => ['video' => 'video']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'type_id' => Yii::t('app', 'Type ID'),
            'status_id' => Yii::t('app', 'Status ID'),
            'count' => Yii::t('app', 'Count'),
            'duration' => Yii::t('app', 'Duration'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(Status::className(), ['status_id' => 'status_id']);
    }

    /**
     * Gets query for [[Type]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTypes()
    {
        return $this->hasOne(TypeDispute::className(), ['id' => 'type_id']);
    }

    /**
     * Gets query for [[Videos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideos()
    {
        return $this->hasOne(Video::className(), ['video' => 'video']);
    }

    /**
     * Gets query for [[Channel]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChanel()
    {
        return $this->hasOne(Chanel::className(), ['channel_id' => 'channel_id']);
    }

    public function trySaveOrder()
    {
        $retryCount = Yii::$app->params['saveOrder.retryCount'];
        for ($i = 0; $i < $retryCount; $i++) {
            try {
                return $this->save();
            } catch (\Exception $ex) {
                if (strpos($ex->getMessage(), 'ui_order__tenant_id__order_number') === false) {
                    throw $ex;
                } else {
                    $this->delay();
                    continue;
                }
            }
        }

        return false;
    }

    protected function delay()
    {
        usleep(mt_rand(0, 500000));
    }

    // случайные значения времеин
    // установка целевого значчения  + запись аднных на момент созддания
    public static function setPeriod(Dispute &$dispute, Video $video)
    {

        $need_short = PreProcessingCreateDisputs::needShortDispute();
        if ($need_short) {
            $dispute->duration = self::duration_short[(int)array_rand(self::duration_short, 1)];
        } else {
            $dispute->duration = self::duration_long[(int)array_rand(self::duration_long, 1)];
        }

        $dispute->time_end = time() + $dispute->duration;
        $dispute->time_end_vote = time() + Setting::getCacheValue(Setting::vote_end_youtube) * $dispute->duration;

        $dispute->category_id = isset($video->category_id) ? $video->category_id : 0;

        $name = $dispute->type;
        $value = $video->$name;

        // расчет целевого параметр
        self::getTarget($dispute, $video, $value);
    }

    // расчет целевого параметр
    public static function getTarget(Dispute &$dispute, Video $video, $value)
    {

        $param = sqrt(1 + ($dispute->duration / 60) / ((time() - $video->publish_at) / 60));
        $target_value = (int)round($param * $value);

        $param_cor = $param * self::coef_correct_target;
        $target_value_cor = (int)round($param_cor * $value);

        if ($target_value_cor > $value) {
            $dispute->count = self::correctCount($target_value_cor);
            $dispute->count_init = $value;
        } elseif ($target_value > $value) {
            $dispute->count = self::correctCount($target_value);
            $dispute->count_init = $value;
        } else {
            $target_value = $value +  self::coef_default_add;
            $dispute->count = self::correctCount($target_value);
            $dispute->count_init = $value;

        }
//        if ($target_value_cor <= $value){
//            $dispute->count = self::correctCount($target_value);
//            $dispute->count_init = $value;
//        }else{
//            $dispute->count = self::correctCount($target_value_cor);
//            $dispute->count_init = $value;
//        }
    }

    public static function correctCount($target_value)
    {
        $digits = strlen((string)$target_value);

        if ($digits > 3) {
//            $halfPower = pow(10, round($digits/2));
            $halfPower = pow(10, round($digits / 5));

            $decimalNumber = $target_value / $halfPower;

            $roundedNumber = ceil($decimalNumber);
            return round($roundedNumber * $halfPower);
        } else {
            $target_value = ceil($target_value / 10) * 10;
            return $target_value;
        }
    }

    // установка статуса
    public static function setStatus(Dispute &$dispute)
    {
        $dispute->status_id = Status::STATUS_CREATE;
    }

    // set id - max + 1
    public static function setMaxId(Dispute &$dispute)
    {
//        $command = \Yii::$app->db->createCommand('SELECT MAX(dispute_id) FROM tbl_dispute ')->queryScalar() ;
        $command = Setting::getValue(Setting::count_dispute);

        if (isset($command)) {
            $command = (int)$command + 1;
        } else {
            $command = 1;
        }

        $dispute->dispute_id = $command;
    }

    public static function correctTextDuspute($text)
    {
        $text = str_replace("<br><font color=#7B2CBF>", " ", $text);
        $text = str_replace("</font><br>", " ", $text);
        return $text;
    }

    public static function getCategoryDispute($hide_dispute, $category, $limit)
    {
        $vote_the = time() + self::threshold_vote;

        $disputes = Dispute::find()
            ->alias('d')
            ->select(['d.*'])
            ->joinWith([
                'chanel ch',
                'types',
                'videos',
                'status',
            ])
            ->where(['d.status_id' => Status::STATUS_ACTIVE])
            ->andWhere(['ch.category_custom' => $category])
            ->andWhere(['>=', 'd.time_end_vote', $vote_the])
            ->andFilterWhere(['not in', 'd.dispute_id', $hide_dispute])
            ->orderBy([
                'd.count' => SORT_DESC,
                'd.duration' => SORT_ASC,
            ])
            ->limit($limit)
            ->asArray()->all();

        return $disputes;
    }

    // TODO получение диспутов из разных категорий
    public static function getDisputeByCategory($client_id, $hide_dispute)
    {
        // сначала получение лимитов по категориям
        $category_client = ClientVoteCategory::getLimitByCategory($client_id);

        $dispute_category = [];
        foreach ($category_client as $category => $limit) {
            $distute = self::getCategoryDispute($hide_dispute, $category, $limit);
            if (count($distute) > 0) {
                $dispute_category = array_merge($dispute_category, $distute);
            }
        }

        return self::formatedArrayActiveDisputes($dispute_category, $client_id);

    }

    // TODO получение диспутов из категории TOP
    public static function getTopDispute($hide_dispute = [], $client_id = null)
    {
        $vote_the = time() + self::threshold_vote;

        $disputes = Dispute::find()
            ->alias('d')
            ->select(['d.*'])
            ->joinWith([
                'chanel ch',
                'types',
                'videos',
                'status',
            ])
            ->where(['d.status_id' => Status::STATUS_ACTIVE])
            ->andWhere(['ch.top' => Chanel::TOP])
            ->andWhere(['>=', 'd.time_end_vote', $vote_the])
            ->andFilterWhere(['not in', 'd.dispute_id', $hide_dispute])
            ->orderBy([
                'd.count' => SORT_DESC,
                'd.duration' => SORT_ASC,
            ])
            ->limit(Chanel::TOP_SHOW)
            ->asArray()->all();


        $dispute_ids = [];
        foreach ($disputes as $dispute) {
            $dis_id = ArrayHelper::getValue($dispute, 'dispute_id');
            if (!is_null($dis_id)) {
                $dispute_ids[] = $dis_id;
            }
        }

        $formated_dispute = self::formatedArrayActiveDisputes($disputes, $client_id);
        return [
            'dispute_ids' => $dispute_ids,
            'dispute_top' => $formated_dispute
        ];

    }

    /* Get ACTIVE CHANNEL_ID and video_id
     *
     * */
    public static function getActiveDisputeParams($fields = [])
    {

        if (count($fields) == 0) {
            return [];
        }

        $columns = implode(",", $fields);
        $dispute_active = self::find()->select($columns)
            ->distinct([$columns])
            ->where(['status_id' => Status::STATUS_ACTIVE])
//            ->createCommand()->getRawSql();
            ->asArray()->all();

        $result['channel_id'] = [];
        $result['video_id'] = [];
        foreach ($dispute_active as $item) {
            if (isset($item['channel_id'])) {
                $result['channel_id'][] = $item['channel_id'];
            }
            if (isset($item['video_id'])) {
                $result['video_id'][] = $item['video_id'];
            }
        }
        return $result;
    }

    public static function formatedArrayActiveDisputes($disputes_active = [], $client_id = null)
    {
        $result = [];
        foreach ($disputes_active as $dispute) {
            $dispute_add = [];
            $dispute_add['id'] = ArrayHelper::getValue($dispute, 'dispute_id', '');


            // по умолчанию
            $dispute_add['videoName'] = '';
            $dispute_add['videoImage'] = '';
            $dispute_add['videoCountViews'] = '';
            $dispute_add['videoPublishAt'] = '';

            $dispute_add['channelName'] = '';
            $dispute_add['channelImage'] = '';
            $dispute_add['channelSubsCount'] = 0;

            $dispute_add['disputeText'] = '';
            // вопрос диспута при голосовании за/против
            $dispute_add['disputeTextMin'] = '';
            $dispute_add['disputeTextMax'] = '';

            $dispute_add['disputePublishAt'] = '';
            $dispute_add['disputeType'] = '';
            $dispute_add['disputeCount'] = '';
            $dispute_add['disputeTrend'] = '';

            $dispute_add['disputeRate'] = '';

            if (is_array($dispute['videos'])) {
                $dispute_add['videoName'] = isset($dispute['videos']['title']) ? $dispute['videos']['title'] : '';


                if (!empty($dispute['videos']['image_maxres'])) {
                    $dispute_add['videoImage'] = $dispute['videos']['image_maxres'];
                } elseif (!empty($dispute['videos']['image_medium'])) {
                    $dispute_add['videoImage'] = $dispute['videos']['image_medium'];
                } elseif (!empty($dispute['videos']['image_high'])) {
                    $dispute_add['videoImage'] = $dispute['videos']['image_high'];
                }

                $dispute_add['videoCountViews'] = self::prettyIntValue(ArrayHelper::getValue($dispute, 'views', 0));
                $dispute_add['videoPublishAt'] = Video::getPrasePublishAt($dispute['videos']['publish_at']);
//                    date("d-m-Y H:i:s", $dispute['videos']['publish_at']);
            }

            if (is_array($dispute['chanel'])) {
                $dispute_add['channelName'] = isset($dispute['chanel']['channel_name']) ? $dispute['chanel']['channel_name'] : '';
                $dispute_add['channelImage'] = isset($dispute['chanel']['thumbnails_default']) ? $dispute['chanel']['thumbnails_default'] : '';
                $dispute_add['channelSubsCount'] = self::prettyIntValue(isset($dispute['chanel']['subs']) ? $dispute['chanel']['subs'] : 0);
            }

            $target_opt = 1;
            if (is_array($dispute['types'])) {
                $text = ArrayHelper::getValue($dispute, 'types.text', '');
                $count_target = self::prettyIntValue(ArrayHelper::getValue($dispute, 'count', 0));

                $type = ArrayHelper::getValue($dispute, 'types.name', '');
                $minute = ArrayHelper::getValue($dispute, 'duration', 60) / 60;

                // TODO целевая переменная в зависимости
                $video_id = ArrayHelper::getValue($dispute, 'video_id');
                list($target_min, $target_max, $target_opt) = ClientVoteDispute::getCountGoal($client_id, $video_id, $count_target);

                $type = \Yii::t('app', $type);
                $text_out = \Yii::t('app', $text, [
                    'count' => $target_opt,
                    'type' => $type,
                    'minute' => $minute
                ]);

                $dispute_add['disputeText'] = $text_out;
                $dispute_add['disputeTextMin'] = \Yii::t('app', $text, [
                    'count' => $target_min,
                    'type' => $type,
                    'minute' => $minute
                ]);
                $dispute_add['disputeTextMax'] = \Yii::t('app', $text, [
                    'count' => $target_max,
                    'type' => $type,
                    'minute' => $minute
                ]);
                $dispute_add['disputeTextRaw'] = Dispute::correctTextDuspute($text_out);

            }

            // Время публикования
            $timePublishDiff = (time() - (int)ArrayHelper::getValue($dispute, 'created_at', 0)) / 60;
            $timePublishDiff = floor($timePublishDiff);
            $dispute_add['disputePublishAt'] = \Yii::t('app', '{minute} minute created', [
                'minute' => $timePublishDiff
            ]);

            $dispute_add['disputeType'] = ArrayHelper::getValue($dispute, 'types.name', ''); // \Yii::t('app',  ArrayHelper::getValue($dispute,'types.name', ''));
            $dispute_add['disputeCount'] = self::prettyIntValue(ArrayHelper::getValue($dispute, 'count_init', ''));

            $video = ArrayHelper::getValue($dispute, 'video', '');

            $trends = VideoYoutube::getTrendVideo($video);
            if (is_null($trends)) {
                throw new UserException(\Yii::t('app', ErrorHandlerApp::keysErrorStr), ErrorHandlerApp::keysError);
            }
            $dispute_add['disputeTrend'] = $trends;
            $dispute_add['disputeRate'] = $target_opt;

            $result[] = $dispute_add;

        }
        return $result;
    }

    public static function formatedArrayClientDisputes($client_disputes = [])
    {

        $result = [];
        $result['all'] = [];
        $result['active'] = [];
        $result['completed'] = [];
        $result['completed']['win'] = [];
        $result['completed']['loss'] = [];

        foreach ($client_disputes as $dispute) {
            $dispute_add = [];
            $dispute_add['id'] = ArrayHelper::getValue($dispute, 'dispute_id', '');


            // по умолчанию
            $dispute_add['videoName'] = '';
            $dispute_add['videoImage'] = '';

            $dispute_add['channelName'] = '';
            $dispute_add['channelImage'] = '';

            $dispute_add['disputeText'] = '';
            $dispute_add['disputePublishAt'] = '';
            $dispute_add['disputeType'] = '';
            $dispute_add['disputeCountInit'] = '';
            $dispute_add['disputeCountGoal'] = '';
            $dispute_add['disputeCountNow'] = '';
            $dispute_add['disputeRate'] = 1;


            if (is_array($dispute['videos'])) {
                $dispute_add['videoName'] = isset($dispute['videos']['title']) ? $dispute['videos']['title'] : '';

                if (isset($dispute['videos']['image_maxres'])) {
                    $dispute_add['videoImage'] = $dispute['videos']['image_maxres'];
                } elseif (isset($dispute['video']['image_medium'])) {
                    $dispute_add['videoImage'] = $dispute['videos']['image_medium'];
                }
            }


            if (is_array($dispute['chanel'])) {
                $dispute_add['channelName'] = isset($dispute['chanel']['channel_name']) ? $dispute['chanel']['channel_name'] : '';
                $dispute_add['channelImage'] = isset($dispute['chanel']['thumbnails_default']) ? $dispute['chanel']['thumbnails_default'] : '';
            }

            if (is_array($dispute['types'])) {
                $count_target = self::prettyIntValue(ArrayHelper::getValue($dispute, 'count_goal', 0));

                $type = ArrayHelper::getValue($dispute, 'types.name', '');
                $minute = ArrayHelper::getValue($dispute, 'duration', 60) / 60;
                $type = \Yii::t('app', $type);

                $compare = (int)ArrayHelper::getValue($dispute, 'compare', 1);

                if ($compare === ClientVoteDispute::TYPE_LESS) {
                    $text = ClientVoteDispute::TRANSLATE_TYPE_LESS;
                } else {
                    $text = ClientVoteDispute::TRANSLATE_TYPE_MORE;
                }

                $text_out = \Yii::t('app', $text, [
                    'count' => $count_target,
                    'type' => $type,
                    'minute' => $minute
                ]);

                $dispute_add['disputeText'] = $text_out;
                $dispute_add['disputeTextRaw'] = Dispute::correctTextDuspute($text_out);
            }

            // Время публикования
            $timePublishDiff = (time() - (int)ArrayHelper::getValue($dispute, 'created_at', 0)) / 60;
            $timePublishDiff = floor($timePublishDiff);
            $dispute_add['disputePublishAt'] = \Yii::t('app', '{minute} minute created', [
                'minute' => $timePublishDiff
            ]);

            $dispute_add['disputeType'] = ArrayHelper::getValue($dispute, 'types.name', '');
            $dispute_add['disputeCoins'] = ArrayHelper::getValue($dispute, 'coins', 0);
            $dispute_add['disputeCoinsWin'] = ArrayHelper::getValue($dispute, 'coins_win', 0);
            $dispute_add['disputeCountInit'] = self::prettyIntValue(ArrayHelper::getValue($dispute, 'count_init', ''));
            $dispute_add['disputeCountGoal'] = self::prettyIntValue(ArrayHelper::getValue($dispute, 'count_goal', ''));
            $dispute_add['disputeCountEnd'] = self::prettyIntValue(ArrayHelper::getValue($dispute, 'count_now', ''));
            $dispute_add['disputeRate'] = ArrayHelper::getValue($dispute, 'rate_win', '');


            $status = (int)ArrayHelper::getValue($dispute, 'status', 1);
            $dispute_add['disputeStatus'] = $status;

            // активный  диспут - по разделам
            if ($status === ClientVoteDispute::STATUS_DEFAULT) {
                $result['active'][] = $dispute_add;
            } elseif ($status === ClientVoteDispute::STATUS_LOSS) {
                $result['completed']['loss'][] = $dispute_add;
            } elseif ($status === ClientVoteDispute::STATUS_WIN) {
                $result['completed']['win'][] = $dispute_add;
            }
            $result['all'][] = $dispute_add;
        }
        return $result;

    }

    public static function prettyIntValue($value)
    {
        return number_format($value, 0, '', ' ');
    }

}
