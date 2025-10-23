<?php

namespace frontend\modules\app\models;

use backend\models\Chanel;
use backend\models\Video;
use backend\models\vote\ClientVoteCategory;
use common\components\dispute\customiz\Customization;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "{{%client_interest_dispute}}".
 *
 * @property int $id
 * @property int|null $client_id
 * @property int|null $channel_id
 * @property int|null $category_id
 * @property int|null $count
 * @property int|null $updated_at
 * @property int|null $created_at
 */
class ClientInterestDispute extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%client_interest_dispute}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'category_id', 'count'], 'integer'],
            [[ 'channel_id'], 'required'],
        ];
    }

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
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'client_id' => Yii::t('app', 'Client ID'),
            'channel_id' => Yii::t('app', 'Channel ID'),
            'video_id' => Yii::t('app', 'Video ID'),
            'category_id' => Yii::t('app', 'Category ID'),
            'count' => Yii::t('app', 'Count'),
        ];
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
    public function getChannel()
    {
        return $this->hasOne(Chanel::class, ['channel_id' => 'channel_id']);
    }


    /**
     * {@inheritdoc}
     * @param integer $client_id
     * @param integer $vote_id
     */
    public static function updateItem($client_id , $vote_id)
    {
        $client_vote = ClientVoteDispute::findOne($vote_id);

        if ($client_vote){

            // интересующий канал + tuj его обновление
            $client_interest = self::find()->where([
                'client_id' => $client_id,
                'channel_id' => $client_vote->channel_id
            ])->one();
            if ($client_interest){
                $client_interest->count +=1;
                $client_interest->save();
            }
            else{
                $client_interest = new ClientInterestDispute();
                $client_interest->client_id = $client_id;
                $client_interest->channel_id = $client_vote->channel_id;
                $client_interest->category_id =  $client_vote->category_id;
                $client_interest->count = 1;
                $client_interest->save();
            }

            Customization::costomizeDispute($client_vote);
//            ClientVoteCategory::updateItem($client_id,$client_vote->category_channel);
//
//            // соранение категорий видео пользоваля в БД
//            Customization::clientVote($client_vote);
        }
    }


}