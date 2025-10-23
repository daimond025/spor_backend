<?php
namespace backend\models\rating;

use Yii;
use DateTime;
use DateTimeZone;
use Exception;
use yii\base\Model;
use backend\models\Status;
use frontend\modules\app\models\ClientDisputes;
use frontend\modules\app\models\ClientVoteDispute;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;

class RatingClientSearch extends ClientVoteDispute
{
    public $email;
    public $name;
    public $surname;
    public $client_id;
    public $value;
    public $value_win;
    public $count;

    public $date_begin;
    public $date_end;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'name', 'surname' ], 'string', 'max' => 255],
            [[ 'name', 'client_id'], 'safe'],
            [['client_id', 'value', 'value_win', 'count'], 'integer'],
            [['date_begin', 'date_end'], 'date', 'format' => 'php:d.m.Y'],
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


        $query = (new Query())
            ->select([
                'd.client_id',
                'c.email',
                'c.name',
                'c.surname',
                new Expression('count(d.id) as count '), // кол-во  ставок
                new Expression('SUM(d.coins) as value '),  // кол-во поставленных  монет
                new Expression('SUM(d.coins_win) as value_win '),  // кол-во выигранных  монет

                'c.created_at as client_create',

            ])
            ->from(ClientVoteDispute::tableName() . ' d ')
            ->leftJoin(ClientDisputes::tableName() . ' c ', 'd.client_id = c.id')
//            ->where(['in', 'd.status', [ClientVoteDispute::STATUS_WIN, ClientVoteDispute::STATUS_WIN_TAKEN]])
            ->andWhere(['not like', 'c.email', '%@test.test', false ])
            ->groupBy(['d.client_id']);
//            ])->createCommand()->getRawSql();


        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 500,
                'forcePageParam' => true,
                'pageSizeParam' => true
            ],
            'sort' => [
//                'defaultOrder' => ['d.client_id' => SORT_ASC],
                'attributes'   => [
                    'client_id' => [
                        'asc' => ['d.client_id' => SORT_ASC],
                        'desc' => ['d.client_id' => SORT_DESC],
                    ],
                    'email' => [
                        'asc' => ['c.email' => SORT_ASC],
                        'desc' => ['c.email' => SORT_DESC],
                    ],
                    'name' => [
                        'asc' => ['c.name' => SORT_ASC],
                        'desc' => ['c.name' => SORT_DESC],
                    ],
                    'surname' => [
                        'asc' => ['c.surname' => SORT_ASC],
                        'desc' => ['c.surname' => SORT_DESC],
                    ],
                    'count' => [
                        'asc' => ['count' => SORT_ASC],
                        'desc' => ['count' => SORT_DESC],
                    ],
                    'value' => [
                        'asc' => ['value' => SORT_ASC],
                        'desc' => ['value' => SORT_DESC],
                    ],
                    'value_win' => [
                        'asc' => ['value_win' => SORT_ASC],
                        'desc' => ['value_win' => SORT_DESC],
                    ],
                    'date_begin' => [
                        'asc' => ['c.created_at' => SORT_ASC],
                        'desc' => ['c.created_at' => SORT_DESC],
                    ],

                ],
            ]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if ($this->validate()) {
            if (strlen($this->date_begin)) {
                $datetime = DateTime::createFromFormat('d.m.Y', $this->date_begin, new DateTimeZone(Yii::$app->timeZone));
                $datetime->setTime(0, 0, 0);
                $query->andWhere(['>=', 'd.created_at', $datetime->getTimestamp()]);
            }

            if (strlen($this->date_end)) {
                $datetime = DateTime::createFromFormat('d.m.Y', $this->date_end, new DateTimeZone(Yii::$app->timeZone));
                $datetime->setTime(23, 59, 59);
                $query->andWhere(['<=', 'd.created_at', $datetime->getTimestamp()]);
            }

            if (strlen($this->client_id) and is_int($this->client_id)) {
                $query->andFilterWhere(['d.client_id' => $this->client_id]);
            }

            if (strlen($this->client_id)) {
                $query->andFilterWhere(['d.client_id' => $this->client_id]);
            }

        }else {
            $query->where('0=1');
        }

        return $dataProvider;
    }
}
