<?php

namespace backend\models\vote;

use backend\models\Chanel;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use function Symfony\Component\String\s;

/**
 * This is the model class for table "{{%client_vote_category}}".
 *
 * @property int $id
 * @property int $client_id
 * @property int|null $top
 * @property int|null $child
 * @property int|null $interview
 * @property int|null $auto
 * @property int|null $show
 * @property int|null $sport
 * @property int $created_at
 * @property int $updated_at
 */
class ClientVoteCategory extends \yii\db\ActiveRecord
{

    // общее количество всех категорий
    const TOTAL_COUNT = 5;

    // НАИМЕНОВАНИЕ КАТЕГОРИЙ
    const CAT_TOP_STR = 'top';
    const CAT_CHILD_STR = 'child';
    const CAT_INTERV_STR = 'interview';
    const CAT_AUTO_STR = 'auto';
    const CAT_SHOW_STR = 'show';
    const CAT_SPORT_STR = 'sport';
    const CAT_DEFAULT_STR = 'default';

    const ARR_CATEGORY = [
        self::CAT_CHILD_STR => Chanel::CAT_CHILD,
        self::CAT_INTERV_STR => Chanel::CAT_INTERV,
        self::CAT_AUTO_STR => Chanel::CAT_AUTO,
        self::CAT_SHOW_STR => Chanel::CAT_SHOW,
        self::CAT_SPORT_STR => Chanel::CAT_SPORT,
    ];
    const TOTAL_COUN = 5;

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
        return '{{%client_vote_category}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id'], 'required'],
            [['client_id', 'top', 'child', 'interview', 'auto', 'show', 'sport', 'created_at', 'updated_at'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'client_id' => Yii::t('app', 'Client ID'),
            'top' => Yii::t('app', 'Top'),
            'child' => Yii::t('app', 'Child'),
            'interview' => Yii::t('app', 'Interview'),
            'auto' => Yii::t('app', 'Auto'),
            'show' => Yii::t('app', 'Show'),
            'sport' => Yii::t('app', 'Sport'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }


    public static function getCategoryNameById($categoryID){
        switch ($categoryID) {
            case Chanel::CAT_TOP:
                return 'top';
            case Chanel::CAT_CHILD:
                return 'child';
            case Chanel::CAT_INTERV:
                return 'interview';
            case Chanel::CAT_AUTO:
                return 'auto';
            case Chanel::CAT_SHOW:
                return 'show';
            case Chanel::CAT_SPORT:
                return 'sport';
            default:
                return Chanel::CAT_DEFAULT;

        }
    }


    public static function updateItem($client_id, $category_channel){
        // категории голосования + его обновление
        $client_interest_category = ClientVoteCategory::find()->where([
            'client_id' => $client_id,
        ])->one();

        $field = ClientVoteCategory::getCategoryNameById($category_channel);

        if ($client_interest_category){
            $client_interest_category->{$field} += 1;
            $client_interest_category->save();
        }else{
            $client_vote_category = new ClientVoteCategory();
            $client_vote_category->client_id = $client_id;
            $client_vote_category->{$field} = 1;
            $client_vote_category->save();
        }
    }

    // уменьшаем значения на единица - пока сумма не станет равной 5
    public static function reduceCategory($data){
        $count_client = array_sum($data);
        while ($count_client > self::TOTAL_COUNT){

            // last element and key
            $last_elem =  (int)end($data);
            $last_key = array_key_last($data);

            if (($last_elem - 1 <=0)){
                unset($data[$last_key]);
            }else{
                $data[$last_key] = $last_elem - 1;
            }
            $count_client = array_sum($data);
        }
        return $data;

    }

    // увеличение до нужной размерности!
    public static function increaseCategory($data){
        $count_client = array_sum($data);
        $total_scaler = self::TOTAL_COUNT;

        $first = true;
        $category_cl_new = [];
        foreach ($data as $cat => $count){
            if ($first){
                $count_new = ceil(($count/$count_client) * $total_scaler);
                $category_cl_new[$cat] = $count_new;
                $first = false;
            }else{
                $count_new = floor(($count/$count_client) * $total_scaler);
                $category_cl_new[$cat] = $count_new;
            }
        }

        if (array_sum($data) > self::TOTAL_COUN){
            return self::reduceCategory($category_cl_new);
        }else{
            return $category_cl_new;
        }
    }

    // размерность равно 0
    public static function zeroCategory(){
        $category_cl = [];
        foreach (self::ARR_CATEGORY as $field => $cat){
            $category_cl[$cat] = 1;
        }
        return $category_cl;
    }

    // МАСШАБИРОВАНИЕ ДО НУЖНОЙ РАЗМЕРНОСТИ
    public static function getLimitScal($category_cl, $total_scaler = self::TOTAL_COUNT){
        arsort($category_cl);

        $count_client = array_sum($category_cl);

        // переопределяем до нужной размерности
        if($count_client >  self::TOTAL_COUNT){
            $category_cl =  self::reduceCategory($category_cl);
        }elseif ($count_client == 0){
            $category_cl = self::zeroCategory();
        }
        else{
            $category_cl =  self::increaseCategory($category_cl);
        }
        return $category_cl;
    }

    // получение лимитов от каждой категии
    public static function getLimitByCategory($client_id){
        $client_category = self::find()->where([
            'client_id' => $client_id,
        ])->one();

        $category_cl = [];
        if ($client_category){
            foreach (self::ARR_CATEGORY as $field => $cat){
                if ($client_category->{$field} > 0){
                    $category_cl[$cat] = $client_category->{$field};
                }
            }
            $category_cl = self::getLimitScal($category_cl);
        }else{
            // если модели нет - по умолчанию всех по одной шт
            $category = new self();
            $category->client_id = $client_id;
            $category->top = 0;
            foreach (self::ARR_CATEGORY as $field => $cat){
                $category->{$field} = 0;
                $category_cl[$cat] = 1;
            }
            $category->save();
        }

        return $category_cl;
    }

    // обнуление категорий и лимитов
    public static function refreshClientCategory($client_id)
    {
        $client_category = self::find()->where([
            'client_id' => $client_id,
        ])->one();

        if (!$client_category) {
            $client_category = new self();
            $client_category->client_id = $client_id;
        }

        foreach (self::ARR_CATEGORY as $field => $cat){
            $client_category->{$field} = 0;
        }
        $client_category->save();
    }


}