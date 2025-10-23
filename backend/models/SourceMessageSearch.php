<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class SourceMessageSearch extends \backend\models\SourceMessage
{
    public $languages = [];
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['category', 'message','languages'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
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
        $query = SourceMessage::find();
        $languages = Yii::$app->getModule('translate-manager')->languages;
        foreach ($languages as $one){
            $query->leftJoin('tbl_message as '.$one, $one.'.id = tbl_source_message.id and '.$one.'.language = "'.$one.'"');
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
        ]);

        $query->andFilterWhere(['like', 'category', $this->category])
            ->andFilterWhere(['like', 'message', $this->message]);
        foreach ($languages as $one){
            if(isset($this->languages[$one]))
                $query->andFilterWhere(['like', $one.'.translation', $this->languages[$one]]);
        }


        return $dataProvider;
    }

    public function getGridColumns(){
        $columns = [
            ['class' => 'yii\grid\SerialColumn'],
            'category',
            'message:ntext'
        ];

        foreach ($this->languages as $one){
            $columns[] = [
                'label' => $one,
                'value' => 'languages.'.$one,
                'filter' => '<input type="text" class="form-control" name="SourceMessageSearch[languages]['.$one.']">',
            ];
        }

        $columns[] = ['class' => 'yii\grid\ActionColumn'];

        return $columns;
    }
}
