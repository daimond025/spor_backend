<?php
namespace backend\modules\dispute\models;

use backend\models\Chanel;
use backend\models\Dispute;
use backend\models\Setting;
use backend\models\Status;
use backend\models\TypeDispute;
use backend\models\Video;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class DisputeSearch extends  Dispute
{
    public $disputeStatus;

    public $disputeType;
    public $disputeVideo;
    public $disputeVideoTitle;
    public $disputeVideoImage;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type_id', 'status_id', 'duration'], 'safe'],
            [['disputeStatus', 'disputeVideoTitle'], 'safe'],
            [['dispute_id'], 'integer'],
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
        $query = Dispute::find();
        $query->joinWith(['status','types', 'videos']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $dataProvider->sort->attributes['disputeVideoTitle'] = [
            'asc' => [Video::tableName().'.title' => SORT_ASC],
            'desc' => [Video::tableName().'.title' => SORT_DESC],
        ];

        $dataProvider->sort->attributes['disputeType'] = [
            'asc' => [TypeDispute::tableName().'.name' => SORT_ASC],
            'desc' => [TypeDispute::tableName().'.name' => SORT_DESC],
        ];

        $dataProvider->sort->attributes['disputeStatus'] = [
            'asc' => [Status::tableName().'.status_id' => SORT_ASC],
            'desc' => [Status::tableName().'.status_id' => SORT_DESC],
        ];


        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'duration' => $this->duration
        ]);

        $query->andFilterWhere(['like', Video::tableName().'.title', $this->disputeVideoTitle]);
        $query->andFilterWhere(['like', Status::tableName().'.status_id', $this->disputeStatus]);

        if (isset($this->dispute_id)){
            $query->andFilterWhere(['like', 'dispute_id', $this->dispute_id]);
        }


        return $dataProvider;
    }

}