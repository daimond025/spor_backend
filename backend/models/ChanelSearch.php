<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Chanel;

/**
 * ChanelSearch represents the model behind the search form of `backend\models\Chanel`.
 */
class ChanelSearch extends Chanel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id',  'created_at', 'updated_at'], 'integer'],
            [['channel_name', 'channel_id', 'playlist_id', 'last_video', 'source', ], 'safe'],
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
    public function search($params)
    {
        $query = Chanel::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
//        $dataProvider->setSort([
//            'attributes' => [
//                'id',
//                'key',
//                'status',
//                'created_at' => [
//                    'asc' => ['created_at' => SORT_ASC],
//                    'desc' => ['created_at' => SORT_DESC],
//                ],
//                'updated_at' => [
//                    'asc' => ['updated_at' => SORT_ASC],
//                    'desc' => ['updated_at' => SORT_DESC],
//                ]
//            ]
//        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'subs' => $this->subs,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'channel_name', $this->channel_name])
            ->andFilterWhere(['like', 'channel_id', $this->channel_id])
            ->andFilterWhere(['like', 'playlist_id', $this->playlist_id])
            ->andFilterWhere(['like', 'last_video', $this->last_video])
            ->andFilterWhere(['like', 'source', $this->source]);

        return $dataProvider;
    }
}
