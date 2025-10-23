<?php
namespace backend\models\competition;

use frontend\modules\app\models\ClientDisputes;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Query;

class ClientCompetitionsSearch extends ClientCompetitions
{
    public $email;
    public $name;
    public $surname;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'client_id', 'coins', 'price_type' ], 'integer'],
            [['user', 'key', 'name', 'surname', 'email'], 'safe'],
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
        $query = ClientCompetitions::find()
        ->alias('t');
        $query->joinWith('client');

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 50,
                'forcePageParam' => true,
                'pageSizeParam' => true
            ],
            'sort' => [
                'attributes'   => [
                    'client_id' => [
                        'asc' => ['t.client_id' => SORT_ASC],
                        'desc' => ['t.client_id' => SORT_DESC],
                    ],
                    'email' => [
                        'asc' => [ClientDisputes::tableName().'.email' => SORT_ASC],
                        'desc' => [ClientDisputes::tableName().'.email' => SORT_DESC],
                    ],
                    'name' => [
                        'asc' => [ClientDisputes::tableName().'.name' => SORT_ASC],
                        'desc' => [ClientDisputes::tableName().'.name' => SORT_DESC],
                    ],
                    'surname' => [
                        'asc' => [ClientDisputes::tableName().'.surname' => SORT_ASC],
                        'desc' => [ClientDisputes::tableName().'.surname' => SORT_DESC],
                    ],
                    'coins' => [
                        'asc' => ['t.coins' => SORT_ASC],
                        'desc' => ['t.coins' => SORT_DESC],
                    ],
                    'price_type' => [
                        'asc' => ['t.price_type' => SORT_ASC],
                        'desc' => ['t.price_type' => SORT_DESC],
                    ],
                    'updated_at' => [
                        'asc' => ['t.created_at' => SORT_ASC],
                        'desc' => ['t.created_at' => SORT_DESC],
                    ],
                    'created_at' => [
                        'asc' => ['t.created_at' => SORT_ASC],
                        'desc' => ['t.created_at' => SORT_DESC],
                    ],

                ],
            ]
        ]);

        $this->load($params);

        if ($this->validate()) {

            if (strlen($this->client_id) && is_int((int)$this->client_id)) {
                $query->andFilterWhere(['t.client_id' => $this->client_id]);
            }

            if (strlen($this->email)) {
                $query->andFilterWhere(['like', ClientDisputes::tableName(). '.email', $this->email]);
            }

            if (strlen($this->name)) {
                $query->andFilterWhere(['like', ClientDisputes::tableName().'.name', $this->name]);
            }

            if (strlen($this->surname)) {
                $query->andFilterWhere(['like', ClientDisputes::tableName().'.surname', $this->surname]);
            }

            if (strlen($this->coins)) {
                $query->andFilterWhere(['t.coins' => $this->coins]);
            }
            if (strlen($this->price_type)) {
                $query->andFilterWhere(['t.price_type' => $this->price_type]);
            }

        }else {
            $query->where('0=1');
        }

        return $dataProvider;
    }
}