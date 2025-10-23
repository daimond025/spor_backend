<?php

namespace frontend\modules\app\models;


use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Status;
use backend\models\TypeDispute;
use backend\models\Video;
use common\components\exception\UserException;
use common\components\rating\RatingLeague;
use frontend\modules\app\ErrorHandlerApp;
use Yii;
use yii\base\ErrorException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\db\Query;
use yii\helpers\ArrayHelper;
use yii\queue\db\Queue;

/**
 * This is the model class for table "tbl_client_vote_dispute".
 *
 * @property int $id
 * @property int $client_id
 * @property int $coins
 * @property float $rate_win
 * @property int $coins_win
 * @property int $dispute_id
 * @property string|null $channel_id
 * @property string $video
 * @property int $video_id
 * @property string|null $type
 * @property int|null $compare
 * @property int $type_id
 * @property int|null $count_now
 * @property int $count_goal
 * @property int $count_init
 * @property int $duration
 * @property int $category_id
 * @property int $category_channel
 * @property int $status
 * @property int $time_end
 * @property int $created_at
 * @property int $updated_at
 */
class ClientVoteDispute extends \yii\db\ActiveRecord
{

    const STATUS_DEFAULT = 1;
    const STATUS_WIN = 3;
    const STATUS_LOSS = 2;
    const STATUS_WIN_TAKEN = 4;
    const STATUS_LOST_TAKEN = 5;

    // TODO параметры за что голосуют большн/меньше
    const TYPE_LESS = 0;
    const TYPE_MORE = 1;
    const TYPE_AVALIABLE = [self::TYPE_LESS, self::TYPE_MORE];

    // TODO перевод
    const TRANSLATE_TYPE_LESS = 'Will there be less than {count} {type} in {minute} minute ?';
    const TRANSLATE_TYPE_MORE = 'Will there be more than {count} {type} in {minute} minute ?';

    // TODO коэффициенты выигрыша
    const WIN_COEF_MAX = 2;
    const WIN_COEF_MIN = 1;
    const WIN_COEF_STEP = 0.1;
    const WIN_COUNT_COEF = 10;
    const TYPE_AVALIABLE_COEF = [self::STATUS_WIN, self::STATUS_WIN_TAKEN, self::STATUS_LOSS, self::STATUS_LOST_TAKEN];

    // TODO коэффициент от целевой переменной
    const COEF_LS_MAX = 1;
    const COEF_LS_MIN = 0.1;
    const COEF_LS_STEP = 0.3;
    // коэффициены для больше
    const COEF_LS_K = -0.001;
    const COEF_LS_B = 0.11;

    const COEF_GT_MIN = 1;
    const COEF_GT_STEP = 0.3;

    const COUND_VOTE = 10;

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

    const SCENARIO_VOTE = 'vote';
    const SCENARIO_SAVE = 'save';
    const SCENARIO_TAKE_COINS = 'get_coins';
    const SCENARIO_DEL_LOST = 'del_lost';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_client_vote_dispute';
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

    /**
     * Gets query for [[Chanel]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChanel()
    {
        return $this->hasOne(Chanel::className(), ['channel_id' => 'channel_id']);
    }

    /**
     * Gets query for [[Video]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideos()
    {
        return $this->hasOne(Video::className(), ['id' => 'video_id']);
    }

    /**
     * Gets query for [[Chanel]].
     *
     * @return \yii\db\TypeDispute
     */
    public function getTypes()
    {
        return $this->hasOne(TypeDispute::className(), ['id' => 'type_id']);
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'coins', 'dispute_id'], 'required', 'on' => [self::SCENARIO_VOTE]],

            // сценарий для взятия монет
            [['dispute_id', 'client_id'], 'required', 'on' => [self::SCENARIO_TAKE_COINS, self::SCENARIO_DEL_LOST]],
            [['dispute_id'], 'checkStatusForGetCoins', 'message' => 'Not permision vote', 'on' => self::SCENARIO_TAKE_COINS],
            [['dispute_id'], 'checkStatusForDelLost', 'message' => 'Not permision vote', 'on' => self::SCENARIO_DEL_LOST],

            [['dispute_id'], 'exist', 'message' => 'Dispute not not exist', 'targetClass' => Dispute::className(),
                'targetAttribute' => ['dispute_id' => 'dispute_id'], 'on' => [self::SCENARIO_VOTE, self::SCENARIO_SAVE]],

            [['coins'], 'checkStatus', 'message' => 'Not permision vote', 'on' => self::SCENARIO_VOTE],
            [['coins'], 'checkEnoughCoins', 'message' => 'Not Enough Coins', 'on' => self::SCENARIO_VOTE],

            [['client_id', 'coins', 'dispute_id', 'video', 'video_id', 'type_id', 'count_goal',
                'count_init', 'duration', 'time_end'], 'required', 'on' => self::SCENARIO_SAVE],

            [['client_id', 'coins', 'dispute_id', 'compare', 'type_id', 'count_now', 'count_goal', 'count_init', 'status',
                'time_end', 'category_channel', 'category_id','created_at', 'updated_at'], 'integer'],

            [['channel_id', 'video', 'type'], 'string', 'max' => 255],
            ['rate_win', 'double'],


        ];
    }


    // проверка того забирания
    public function checkStatusForGetCoins()
    {
        $dispute = self::find()->where([
            'dispute_id' => $this->dispute_id,
            'client_id' => $this->client_id
        ])->one();

        if (is_null($dispute)) {
            $this->addError('dispute_id', 'Dispute vote not exist');
        } elseif (!in_array($dispute->status, [self::STATUS_WIN])) {
            $this->addError('coins', 'Not permision taken status. Status uncorrect');
        } elseif ((int)$dispute->client_id !== (int)$this->client_id) {
            $this->addError('coins', 'Not permision taken another client_id');
        } elseif ((int)$dispute->coins_win <= 0) {
            $this->addError('coins', 'Not permision taken  coins_win below 0');
        }
    }

    // проверка на удаление
    public function checkStatusForDelLost()
    {
        $dispute = self::find()->where([
            'dispute_id' => $this->dispute_id,
            'client_id' => $this->client_id
        ])->one();

        if (is_null($dispute)) {
            $this->addError('dispute_id', 'Dispute vote not exist');
        } elseif (!in_array($dispute->status, [self::STATUS_LOSS])) {
            $this->addError('coins', 'Not permision taken status. Status uncorrect');
        } elseif ((int)$dispute->client_id !== (int)$this->client_id) {
            $this->addError('coins', 'Not permision taken another client_id');
        }
    }

    // проверка статуса
    public function checkStatus()
    {
        $dispute = Dispute::find()->where([
            'dispute_id' => $this->dispute_id
        ])->one();

        if (is_null($dispute)) {
            $this->addError('dispute_id', 'Dispute not exist');
        } elseif (!in_array($dispute->status_id, [Status::STATUS_ACTIVE, Status::STATUS_CREATE])) {
            $this->addError('coins', 'Not permision vote');
        }
    }

    public function checkEnoughCoins()
    {
        $client = ClientDisputes::findOne([
            'id' => $this->client_id
        ]);

        $positive_diff = $client->coins - $this->coins;
        if ($positive_diff < 0) {
            $this->addError('coins', 'Not enounth coins');
        }

        if (!in_array((int)$this->compare, self::TYPE_AVALIABLE)) {
            $this->addError('coins', 'Not permision compare');
        }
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
            'dispute_id' => Yii::t('app', 'Dispute ID'),
            'channel_id' => Yii::t('app', 'Channel ID'),
            'video' => Yii::t('app', 'Video'),
            'type' => Yii::t('app', 'Type'),
            'compare' => Yii::t('app', 'Compare'),
            'type_id' => Yii::t('app', 'Type ID'),
            'count_now' => Yii::t('app', 'Count Now'),
            'count_goal' => Yii::t('app', 'Count Goal'),
            'count_init' => Yii::t('app', 'Count Init'),
            'status' => Yii::t('app', 'Status'),
            'time_end' => Yii::t('app', 'Time End'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    // функция изменение целевой переменной
    public function setCountGoal(){

        // изменим цеоевой показатель
        if ($this->compare === self::TYPE_LESS){

            $coef = $this->getCoefLess();
        }else{
            $coef = $this->getCoefGt();
        }

        $count_goal = (int)$this->count_goal;

        $count_diff = $coef * ( (int)$this->count_goal -  $this->count_init);
        $count = ceil($this->count_init + $count_diff);

        $this->count_goal = $count ;
        $this->rate_win = $coef;
    }

//     функция для списка диспутов клиенту
//     определим как - возьмеме что он больше всего брал - так ти определим
    public static function getCountGoal($client_id,$video_id, $count_target){
        if (is_null($client_id) || is_null($video_id)){
            $count_target = Dispute::prettyIntValue($count_target);
            return [$count_target,$count_target,$count_target  ];
        }

        $client_video_ls = self::find()
            ->where(['client_id' => $client_id])
            ->andWhere(['video_id' => $video_id])
            ->andWhere(['compare' => self::TYPE_LESS])
//            ->andWhere(['in', 'status', self::TYPE_AVALIABLE_COEF])
            ->count();
        $coef_min =  self::calculateCoefLess($client_video_ls);


        $client_video_gt = self::find()
            ->where(['client_id' => $client_id])
            ->andWhere(['video_id' => $video_id])
            ->andWhere(['compare' => self::TYPE_MORE])
//            ->andWhere(['in', 'status', self::TYPE_AVALIABLE_COEF])
            ->count();
        $coef_max =  self::calculateCoefGt($client_video_gt);


        $coef_optimal = $coef_min;
        if ($client_video_gt >= $client_video_ls){
            $coef_optimal = $client_video_gt;
        }

        // параметры видео
        $dispute= Dispute::find()->where(['video_id' =>$video_id ])->one();
        $count_goal = $dispute->count;
        $count_init = $dispute->count_init;

        $goal_init =  (int)$count_goal -  $count_init;

        // для минимума
        $count_min = $coef_min * ($goal_init);
        $count_min = ceil($count_init + $count_min);

        // для макимума
        $count_max = $coef_max * ($goal_init);
        $count_max = ceil($count_init + $count_max);

        // оптимальное
        $count_opt = $coef_optimal * ($goal_init);
        $count_opt = ceil($count_init + $count_opt);

        $count_min = ($coef_min == self::COEF_LS_MAX) ? Dispute::correctCount($count_min) : $count_min;
        $count_max = ($coef_max == self::COEF_LS_MAX) ? Dispute::correctCount($count_max) : $count_max;
        $count_opt = ($coef_optimal == self::COEF_LS_MAX) ? Dispute::correctCount($count_min) : $count_min;

        $count_min = Dispute::prettyIntValue($count_min);
        $count_max = Dispute::prettyIntValue($count_max);
        $count_opt = Dispute::prettyIntValue($count_opt);
        return [$count_min,$count_max,$count_opt  ];
    }


    public function getCoefLess($client_id = null, $video_id = null ){
        $client_id = is_null($client_id) ? $this->client_id : $client_id;
        $video_id = is_null($video_id) ? $this->video_id : $video_id;

        $client_video_ls = self::find()
            ->where(['client_id' => $client_id])
            ->andWhere(['video_id' => $video_id])
            ->andWhere(['compare' => self::TYPE_LESS])
//            ->andWhere(['in', 'status', self::TYPE_AVALIABLE_COEF])
            ->count();
        return self::calculateCoefLess((int)$client_video_ls);
    }
    public static function calculateCoefLess($client_video_ls){
        $coef = 0;
        if ($client_video_ls >= self::COUND_VOTE ){
            $coef = self::COEF_LS_MIN;
        }else
        {
            $rate = self::COEF_LS_MAX - ($client_video_ls) * self::COEF_GT_STEP;
            if ($rate <= self::COEF_LS_MIN){
                $coef = abs($client_video_ls * self::COEF_LS_K + self::COEF_LS_B);
//                $coef = self::COEF_LS_MIN;
            }else{
                $coef = $rate;
            }

        }
        return $coef;
    }

    public function getCoefGt($client_id = null, $video_id = null ){
        $client_id = is_null($client_id) ? $this->client_id : $client_id;
        $video_idd = is_null($video_id) ? $this->video_id : $video_id;
        $client_video = self::find()
            ->where(['client_id' => $client_id])
            ->andWhere(['video_id' => $video_idd])
            ->andWhere(['compare' => self::TYPE_MORE])
//            ->andWhere(['in', 'status', self::TYPE_AVALIABLE_COEF])
            ->count();
        return self::calculateCoefGt((int)$client_video);
//        $coef = self::COEF_LS_MAX + count($client_video) * self::COEF_GT_STEP;
//        return $coef;
    }
    public static function calculateCoefGt($client_video){
        $coef = self::COEF_LS_MAX + ($client_video) * self::COEF_GT_STEP;
        return $coef;
    }


    // получить сценарий - если все норм
    public function redefineParams()
    {
        // если вставка данных - поднянем данные из другой таблицы
        if ((self::getScenario() == self::SCENARIO_VOTE)) {

            $active_dispute = Dispute::find()->where([
                'dispute_id' => $this->dispute_id
            ])->asArray()->one();

            // переимунуем некоторые зеначения
            $params = array_merge($this->getAttributes(), $active_dispute);

            $params['status'] = self::STATUS_DEFAULT;
            $params['count_goal'] = ArrayHelper::getValue($params, 'count', '');
            $params['video_id'] = Video::getVideoByVideo(ArrayHelper::getValue($params, 'video', ''), 'id');
            unset($params['created_at']);
            unset($params['updated_at']);
            unset($params['id']);

//            unset($this->coins);

            $this->setScenario(self::SCENARIO_SAVE);
            $this->load($params, '');

            // установка целевого параметра
            $this->setCountGoal();

            if (!$this->validate()) {
                $error_str = '';
                foreach ($this->errors as $key => $value) {
                    if (is_array($value) && (count($value) > 0)) {
                        $error_str = reset($value);
                    }
                }
                throw new \LogicException(ErrorHandlerApp::validateError, $error_str);
            }
        }
    }

    // функция сохранения
    public function safelySave()
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->redefineParams();

            $client = ClientDisputes::findOne([
                'id' => $this->client_id
            ]);
            $client->coins -= $this->coins;

            $client->save();
            $this->save();

            $transaction->commit();
            return [ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, $this->id];

        } catch (\Exception $e) {
            $transaction->rollBack();
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr, 0];
        }
    }

    /** getActiveClientDispute
     * @param string $client_id
     * @return array
     */
    public static function getHideDisputes($client_id = '')
    {
        $hide = self::find()->select('dispute_id')->where([
            'client_id' => $client_id,
            'status' => self::STATUS_DEFAULT,
        ])->asArray()->all();

        $hide_arr = [];
        foreach ($hide as $item) {
            if (isset($item['dispute_id'])) {
                $hide_arr[] = $item['dispute_id'];
            }
        }
        return $hide_arr;
    }


    /** getClintVoteDispute
     * @param string $client_id
     * @return array
     */
    public static function getClintVoteDispute($client_id = '')
    {
        $vote_dispute = self::find()->select('dispute_id,channel_id,video_id,type')->where([
            'client_id' => $client_id,
            'status' => self::STATUS_DEFAULT,
        ])->asArray()->all();


        $vote_id = [];
        $vote = [];
        foreach ($vote_dispute as $item) {
            $channel_id = ArrayHelper::getValue($item, 'channel_id', '');
            $video_id = ArrayHelper::getValue($item, 'video_id', '');
            $type = ArrayHelper::getValue($item, 'type', '');
            ArrayHelper::setValue($vote, [$channel_id, $video_id], ['type' => $type]);

            $dispute_id = ArrayHelper::getValue($item, 'dispute_id', '');
            $vote_id[] = $dispute_id;
        }

        $ret['type'] = $vote;
        $ret['dispute_ids'] = array_unique($vote_id);
        return $ret;
    }


    /**
     * @param integer $client_id
     * @param array $status
     */
    public static function getClientDisputeByClietIDAndStatus($client_id, $status)
    {
        $client_disputes = self::find()->alias('d')
            ->select(['d.*'])
            ->joinWith([
                'chanel',
                'types',
                'videos',
            ])
            ->orderBy(['d.coins_win' => SORT_DESC])
            ->where(['client_id' => $client_id])
            ->andWhere(['in', 'd.status', $status])
//                ->createCommand()->getRawSql();
            ->asArray()->all();

        if (count($client_disputes) > 0) {
            return Dispute::formatedArrayClientDisputes($client_disputes);
        } else {
            return [];
        }
    }

    /*
     * Взятике всех споров
     * @param integer $client_id
     * */
    public static function getAllDisputes($clientId = '')
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $client = ClientDisputes::findOne([
                'id' => $clientId
            ]);

            // ВЫИГРЫШИ
            $disputes_win = self::find()
                ->where(['client_id' => $clientId])
                ->andWhere(['status' => self::STATUS_WIN])
                ->all();

            foreach ($disputes_win as $disputes) {
                $client->coins += (int)$disputes->coins_win;

                $disputes->coins_win = 0;
                $disputes->status = ClientVoteDispute::STATUS_WIN_TAKEN;

                $disputes->save();
            }

            // ПРОигрышыи
            $disputes_lost = self::find()
                ->where(['client_id' => $clientId])
                ->andWhere(['status' => self::STATUS_LOSS])
                ->all();

            foreach ($disputes_lost as $disputes) {
                $disputes->coins_win = 0;
                $disputes->status = ClientVoteDispute::STATUS_LOST_TAKEN;
                $disputes->save();
            }

            if (count($disputes_win) > 0) {
                $client->save();
            }
            $transaction->commit();
            return [ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, $client->coins];
        } catch (UserException $e) {
            $transaction->rollBack();
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr, 0];
        }
    }

    /*
     * Взятике всех споров выигрышных
     * @param integer $client_id
     * */
    public static function getAllWinCoins($clientId = '')
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $client = ClientDisputes::findOne([
                'id' => $clientId
            ]);

            $disputes_win = self::find()
                ->where(['client_id' => $clientId])
                ->andWhere(['status' => self::STATUS_WIN])
                ->all();


            foreach ($disputes_win as $disputes) {
                $client->coins += (int)$disputes->coins_win;

                $disputes->coins_win = 0;
                $disputes->status = ClientVoteDispute::STATUS_WIN_TAKEN;

                $disputes->save();
            }

            if (count($disputes_win) > 0) {
                $client->save();
                $transaction->commit();
            }
            return [ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, $client->coins];
        } catch (UserException $e) {
            $transaction->rollBack();
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr, 0];
        }
    }

    /*
     * Взятике всех споров проигрышных
    * @param integer $client_id
    * */
    public static function getAllLostCoins($clientId = '')
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $client = ClientDisputes::findOne([
                'id' => $clientId
            ]);

            $disputes_lost = self::find()
                ->where(['client_id' => $clientId])
                ->andWhere(['status' => self::STATUS_LOSS])
                ->all();

            foreach ($disputes_lost as $disputes) {

                $disputes->coins_win = 0;
                $disputes->status = ClientVoteDispute::STATUS_LOST_TAKEN;

                $disputes->save();
            }


            if (count($disputes_lost) > 0) {
                $transaction->commit();
            }
            return [ErrorHandlerApp::successCode, ErrorHandlerApp::successCodeStr, $client->coins];
        } catch (UserException $e) {
            $transaction->rollBack();
            return [ErrorHandlerApp::generaleError, ErrorHandlerApp::generaleErrorStr, 0];
        }
    }


    // РЕЙТИНГ - кто больше выиграл за прошедший день/неделю по сумме
    public static function getRatingCoinsWinCountOLD($begin = null, $end = null, $mail = null)
    {
        if (is_null($begin) && is_null($end)) {
            return [];
        }
        $data = (new Query())
            ->select([
                new Expression('SUM(d.coins) * 2 as value '),
                'c.email'
            ])
            ->from(self::tableName() . ' d ')
            ->leftJoin(ClientDisputes::tableName() . ' c ', 'd.client_id = c.id')
            ->where(['in', 'd.status', [self::STATUS_WIN, self::STATUS_WIN_TAKEN]])
            ->andWhere(['>=', 'd.created_at', $begin])
            ->andWhere(['<=', 'd.created_at', $end])
            ->groupBy(['d.client_id'])
            ->orderBy([
                'value' => SORT_DESC,
            ])->all();
        return \Yii::$app->ratingLeague->devideToLeague($data, $mail);
    }

    public static function getRatingCoinsWinCount($begin = null, $end = null, $mail = null)
    {

        if (is_null($begin) && is_null($end)) {
            return [];
        }

        $data = (new Query())
            ->select([
                new Expression('SUM(d.coins) * 2 as value '),
                'c.email'
            ])
            ->from(self::tableName() . ' d ')
            ->leftJoin(ClientDisputes::tableName() . ' c ', 'd.client_id = c.id')
            ->where(['in', 'd.status', [self::STATUS_WIN, self::STATUS_WIN_TAKEN]])
            ->andWhere(['>=', 'd.created_at', $begin])
            ->andWhere(['<=', 'd.created_at', $end])
            ->groupBy(['d.client_id'])
            ->orderBy([
                'value' => SORT_DESC,
//                'c.email' => SORT_DESC
            ])->all();

        $league =  \Yii::$app->ratingLeague->devideToLeague($data, $mail);


        $rating= [];
        $rating['place'] = ArrayHelper::getValue($league, 'place');

        $rating['value'] = ArrayHelper::getValue($league, 'value');
        $rating['league'] = ArrayHelper::getValue($league, 'placeLeague');
        $rating['count_all'] = count($data);
        $rating['count_in_league'] = -1 ;
        if (is_array($league['league'][$rating['league']])){
            $rating['count_in_league'] = count($league['league'][$rating['league']]);
        }


        $rating['count_before'] = 0;
        foreach ($data as $item){
            $email_user = ArrayHelper::getValue($item, 'email');
            if ($mail === $email_user){
                break;
            }
            $rating['count_before'] +=1;
        }

        return $rating;
    }

    // ретингй - кто больше выиграл за прошедщий день/неделю - одной ставкой
    public static function getRatingCoinsOneRateOLD($begin = null, $end = null, $mail = null)
    {

        if (is_null($begin) && is_null($end)) {
            return [];
        }


        $data = (new Query())
            ->select([
                new Expression('max(d.coins) * 2 as value '),
                'c.email'
            ])
            ->from(self::tableName() . ' d ')
            ->leftJoin(ClientDisputes::tableName() . ' c ', 'd.client_id = c.id')
            ->where(['in', 'd.status', [self::STATUS_WIN, self::STATUS_WIN_TAKEN]])
            ->andWhere(['>=', 'd.created_at', $begin])
            ->andWhere(['<=', 'd.created_at', $end])
            ->groupBy(['d.client_id'])
            ->orderBy([
                'value' => SORT_DESC,
            ])->all();

        return \Yii::$app->ratingLeague->devideToLeague($data, $mail);
    }

    public static function getRatingCoinsOneRate($begin = null, $end = null, $mail = null)
    {
        // значения по умолчанию
        $rating['value'] = 0;

        if (is_null($begin) && is_null($end)) {
            return [];
        }


        $data = (new Query())
            ->select([
                new Expression('max(d.coins) * 2 as value '),
                'c.email'
            ])
            ->from(self::tableName() . ' d ')
            ->leftJoin(ClientDisputes::tableName() . ' c ', 'd.client_id = c.id')
            ->where(['in', 'd.status', [self::STATUS_WIN, self::STATUS_WIN_TAKEN]])
            ->andWhere(['>=', 'd.created_at', $begin])
            ->andWhere(['<=', 'd.created_at', $end])
            ->andFilterWhere(['c.email' => $mail])
            ->groupBy(['d.client_id'])
            ->orderBy([
                'value' => SORT_DESC,
            ])->all();

        foreach ($data as $item) {
            $val = ArrayHelper::getValue($item, 'value', null);
            $email = ArrayHelper::getValue($item, 'email', null);

            if ($email == $mail) {
                $rating['value'] = $val;
                break;
            }

        }
        return $rating;
    }

    // ретингй - кто больше проиграл за прошедщий день/неделю
    public static function getRatingCoinsLostCountOLD($begin = null, $end = null, $mail = null)
    {

        if (is_null($begin) && is_null($end)) {
            return [];
        }

        $data = (new Query())
            ->select([
                new Expression('SUM(d.coins) as value '),
                'c.email'
            ])
            ->from(self::tableName() . ' d ')
            ->leftJoin(ClientDisputes::tableName() . ' c ', 'd.client_id = c.id')
            ->where(['in', 'd.status', [self::STATUS_LOSS, self::STATUS_LOST_TAKEN]])
            ->andWhere(['>=', 'd.created_at', $begin])
            ->andWhere(['<=', 'd.created_at', $end])
            ->groupBy(['d.client_id'])
            ->orderBy([
                'value' => SORT_DESC,
            ])->all();
        return \Yii::$app->ratingLeague->devideToLeague($data, $mail);
    }

    // ретингй - кто больше проиграл за прошедщий день/неделю
    public static function getRatingCoinsLostCount($begin = null, $end = null, $mail = null)
    {
        // значения по умолчанию
        $rating['value'] = 0;

        if (is_null($begin) && is_null($end)) {
            return [];
        }

        $data = (new Query())
            ->select([
                new Expression('SUM(d.coins) as value '),
                'c.email'
            ])
            ->from(self::tableName() . ' d ')
            ->leftJoin(ClientDisputes::tableName() . ' c ', 'd.client_id = c.id')
            ->where(['in', 'd.status', [self::STATUS_LOSS, self::STATUS_LOST_TAKEN]])
            ->andWhere(['>=', 'd.created_at', $begin])
            ->andWhere(['<=', 'd.created_at', $end])
            ->andFilterWhere(['c.email' => $mail])
            ->groupBy(['d.client_id'])
            ->orderBy([
                'value' => SORT_DESC,
            ])->all();


        foreach ($data as $item) {
            $val = ArrayHelper::getValue($item, 'value', null);
            $email = ArrayHelper::getValue($item, 'email', null);

            if ($email == $mail) {
                $rating['value'] = $val;
                break;
            }
        }
        return $rating;
    }

}


