<?php
namespace backend\modules\user_info\models;


use backend\models\Video;
use \frontend\modules\app\models\ClientVoteVideo;
use \frontend\modules\app\models\ClientDisputes;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class ClientInstanseVote extends ClientVoteVideo
{
    public $clientID;
    public $clientEmail;
    public $clientName;
    public $clientSurname;

    public $videoLeftTitle;
    public $videoLeftImage;

    public $videoRightTitle;
    public $videoRightImage;

    public $VideoType;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'coins_win', 'coins', 'count_left', 'count_right', 'status'], 'integer'],
            [['clientEmail', 'clientName', 'clientSurname',
                'videoLeftTitle', 'videoLeftImage',
                'videoRightTitle', 'videoRightImage', 'VideoType'], 'string', 'max' => 255],

            [['clientEmail', 'clientName', 'clientSurname'], 'filter', 'filter' => 'trim', 'skipOnArray' => true],
            [['client_id'], 'exist',  'targetClass' => ClientDisputes::className(), 'targetAttribute' => ['client_id' => 'id']],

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

        $query = ClientVoteVideo::find();
        $query->joinWith(['client','videoLeft', 'videoRight', 'videoTarget']);

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $dataProvider->setSort([
            'attributes' => [
                'id',
                'client_id',
                'count_left',
                'count_right',

                'coins' => [
                    'asc' => ['coins' => SORT_ASC],
                    'desc' => ['coins' => SORT_DESC],
                ],
                'coins_win' => [
                    'asc' => ['coins_win' => SORT_ASC],
                    'desc' => ['coins_win' => SORT_DESC],
                ],

                'status' => [
                    'asc' => ['status' => SORT_ASC],
                    'desc' => ['status' => SORT_DESC],
                ],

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


                'videoLeftTitle' => [
                    'asc' => [Video::tableName().'.title' => SORT_ASC],
                    'desc' => [Video::tableName().'.title' => SORT_DESC],
                ],
                'videoRightTitle' => [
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
            'count_left' => $this->count_left,
            'count_right' => $this->count_right,
        ]);

        $query->andFilterWhere(['like', self::tableName().'.status', $this->status]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.email', $this->clientEmail]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.name', $this->clientName]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.surname', $this->clientSurname]);

        $query->andFilterWhere(['like', Video::tableName().'.title', $this->videoLeftTitle]);
        $query->andFilterWhere(['like', Video::tableName().'.title', $this->videoRightTitle]);
        $query->andFilterWhere(['like', self::tableName().'.coins_win', $this->coins_win]);
        $query->andFilterWhere(['like', self::tableName().'.coins', $this->coins]);


        return $dataProvider;
    }
}