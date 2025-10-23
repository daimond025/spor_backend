<?php
namespace backend\models\competition;

use frontend\modules\app\models\ClientDisputes;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "tbl_client_competitions".
 *
 * @property int $id
 * @property int $client_id
 * @property int $coins
 * @property int|null $type
 * @property int $price_type
 * @property int $created_at
 * @property int $updated_at
 */
class ClientCompetitions extends \yii\db\ActiveRecord
{

    const PRIZE_NO =0;
    const PRIZE_NO_STR = "Нет призов";
    const PRIZE_TYPE_1 = 1;
    const PRIZE_TYPE_1_STR = "Колонка JBL Charge 5";
    const PRIZE_TYPE_2 = 2;
    const PRIZE_TYPE_2_STR = "Колонка JBL Go 3";

    const PRICE =  [
        self::PRIZE_NO => self::PRIZE_NO_STR,
        self::PRIZE_TYPE_1 => self::PRIZE_TYPE_1_STR,
        self::PRIZE_TYPE_2 => self::PRIZE_TYPE_2_STR,
    ];

    const SUCESS = 1;
    const ERROR = 0;

    const SCENARIO_SAVE = 'save';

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
        return '{{%client_competitions}}';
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
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'coins'], 'required'],
            [['client_id', 'coins', 'type', 'price_type', 'created_at', 'updated_at'], 'integer'],
            [['coins'], 'checkEnoughCoins', 'message' => 'Not Enough Coins', 'on' => self::SCENARIO_SAVE],
        ];
    }


    public function checkEnoughCoins()
    {
        $client = ClientDisputes::findOne([
            'id' => $this->client_id
        ]);

        if (!$client){
            $this->addError('coins', 'Not exist client');
        }


        if ($this->coins <= 0){
            $this->addError('coins', 'Not negative coins');
        }

        $positive_diff = $client->coins - $this->coins;

        if ($positive_diff < 0) {
            $this->addError('coins', 'Not enounth coins');
        }
    }


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'client_id' => 'Client ID',
            'coins' => 'Coins',
            'type' => 'Type',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}