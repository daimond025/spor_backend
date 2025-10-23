<?php

namespace backend\models;

use backend\models\Video;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ChanelSearch represents the model behind the search form of `backend\models\Chanel`.
 */
class VideoSearch extends Video
{
    public $chanelName;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at', 'updated_at'], 'integer'],
            [['chanel', 'video', 'title', 'chanelName' ], 'safe'],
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
        $query = Video::find();
        $query->joinWith('channel');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $dataProvider->sort->attributes['chanelName'] = [
            'asc' => [Chanel::tableName().'.channel_name' => SORT_ASC],
            'desc' => [Chanel::tableName().'.channel_name' => SORT_DESC],
        ];
//        $dataProvider->setSort([
//            'attributes' => [
//                'image_medium',
//                'key',
//                'status',
//                'channel' => [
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
            'chanel' => $this->chanel,
            'comment' => $this->comment,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'chanel', $this->chanel])
            ->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'source', $this->source])
            ->andFilterWhere(['like', Chanel::tableName().'.channel_name', $this->chanelName]);


        return $dataProvider;
    }
}
