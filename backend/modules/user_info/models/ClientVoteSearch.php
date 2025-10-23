<?php
namespace backend\modules\user_info\models;


use backend\models\TypeDispute;
use backend\models\Video;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientHideDispute;
use frontend\modules\app\models\ClientVoteDispute;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ClientVoteSearch extends  ClientVoteDispute
{

    public $clientEmail;
    public $clientName;
    public $clientSurname;
    public $disputeVideoTitle;
    public $disputeVideo;
    public $disputeType;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'dispute_id', 'coins_win', 'coins'], 'integer'],
            [['clientEmail', 'clientName', 'clientSurname', 'disputeVideoTitle', 'status'], 'string', 'max' => 255],

            [['clientEmail', 'clientName', 'clientSurname'], 'filter', 'filter' => 'trim', 'skipOnArray' => true],
            [['client_id'], 'exist',  'targetClass' => ClientDisputes::className(), 'targetAttribute' => ['client_id' => 'id']]

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }


    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params){

        $query = ClientVoteDispute::find();
        $query->joinWith(['client','chanel', 'videos', 'types']);

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);


        $dataProvider->setSort([
            'attributes' => [
                'clientEmail' => [
                    'asc' => [ClientDisputes::tableName().'.name' => SORT_ASC],
                    'desc' => [ClientDisputes::tableName().'.name' => SORT_DESC],
                ],
                'clientName' => [
                    'asc' => [ClientDisputes::tableName().'.name' => SORT_ASC],
                    'desc' => [ClientDisputes::tableName().'.name' => SORT_DESC],
                ],
                'clientSurname' => [
                    'asc' => [ClientDisputes::tableName().'.surname' => SORT_ASC],
                    'desc' => [ClientDisputes::tableName().'.surname' => SORT_DESC],
                ],
                'disputeType' => [
                    'asc' => [TypeDispute::tableName().'.name' => SORT_ASC],
                    'desc' => [TypeDispute::tableName().'.name' => SORT_DESC],
                ],

                'client_id',
                'dispute_id',
                'count_init',
                'count_goal',
                'count_now',
                'disputeVideoTitle' => [
                    'asc' => [Video::tableName().'.title' => SORT_ASC],
                    'desc' => [Video::tableName().'.title' => SORT_DESC],
                ],
                'status' => [
                    'asc' => ['status' => SORT_ASC],
                    'desc' => ['status' => SORT_DESC],
                ],
                'created_at' => [
                    'asc' => ['created_at' => SORT_ASC],
                    'desc' => ['created_at' => SORT_DESC],
                ],
                'coins' => [
                    'asc' => ['coins' => SORT_ASC],
                    'desc' => ['coins' => SORT_DESC],
                ],
                'coins_win' => [
                    'asc' => ['coins_win' => SORT_ASC],
                    'desc' => ['coins_win' => SORT_DESC],
                ],
                'rate_win' => [
                    'asc' => ['rate_win' => SORT_ASC],
                    'desc' => ['rate_win' => SORT_DESC],
                ]


            ]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'client_id' => $this->client_id,
            'dispute_id' => $this->dispute_id,
            'coins_win' => $this->coins_win,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', ClientDisputes::tableName().'.email', $this->clientEmail]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.name', $this->clientName]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.surname', $this->clientSurname]);

        $query->andFilterWhere(['like', Video::tableName().'.title', $this->disputeVideoTitle]);
        $query->andFilterWhere(['like', self::tableName().'.coins', $this->coins]);
        $query->andFilterWhere(['like', self::tableName().'.status', $this->status]);

        return $dataProvider;
    }


}
