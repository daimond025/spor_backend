<?php

namespace backend\modules\user_info\models;

use backend\models\Dispute;
use backend\models\TypeDispute;
use backend\models\Video;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientHideDispute;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ClientVoteHideSearch extends ClientHideDispute
{
    public $disputeType;
    public $disputeVideo;
    public $disputeVideoTitle;
    public $clientEmail;
    public $clientName;
    public $clientSurname;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id'], 'integer'],
            [['clientEmail', 'clientName', 'clientSurname',  'disputeVideoTitle'], 'string', 'max' => 255],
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

        $query = ClientHideDispute::find();
        $query->joinWith(['client', 'video']);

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
                'count',
                'disputeVideoTitle' => [
                    'asc' => [Video::tableName().'.title' => SORT_ASC],
                    'desc' => [Video::tableName().'.title' => SORT_DESC],
                ],
                'updated_at' => [
                    'asc' => ['updated_at' => SORT_ASC],
                    'desc' => ['updated_at' => SORT_DESC],
                ],
                'created_at' => [
                    'asc' => ['created_at' => SORT_ASC],
                    'desc' => ['created_at' => SORT_DESC],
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
            'updated_at' => $this->updated_at,
            'created_at' => $this->created_at,
        ]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.name', $this->clientName]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.surname', $this->clientSurname]);
        $query->andFilterWhere(['like', ClientDisputes::tableName().'.email', $this->clientEmail]);
        $query->andFilterWhere(['like', Video::tableName().'.title', $this->disputeVideoTitle]);

        return $dataProvider;
    }

}
