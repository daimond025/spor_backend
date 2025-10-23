<?php
namespace common\components\rating;

use yii\base\Component;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class RatingLeague extends Component
{
    // количество лиг
    const countLeague =  3;
    const league =  'league';

    // название лиг
    const LeagueGold = 'gold';
    const LeagueSilver = 'silver';
    const LeagueBronze = 'bronze';

    // место
    const placeUserField = 'place';
    const placeUser = -1;

    // кол-во
    const placeUserValueField = 'value';
    const placeUserValue = -1;

    // лига
    const placeUserLeagueField = 'placeLeague';
    const placeUserLeague = self::LeagueBronze;


    public function init()
    {
        parent::init();
    }

    // функция разделения на на лиги на три лиги
    public function devideToLeague($data = [], $email = null)
    {
        $league[self::league][self::LeagueGold] = [];
        $league[self::league][self::LeagueSilver] = [];
        $league[self::league][self::LeagueBronze] = [];

        // по умолчанию места и лига
        $league[self::placeUserField] = self::placeUser;
        $league[self::placeUserValueField] = self::placeUserValue;
        $league[self::placeUserLeagueField] = self::placeUserLeague;

        $countPerOne = $this->getCountByLeague($data);

        $fill_gold = true;
        $fill_silver = true;

        // параметры текущего перебора
        foreach ($data as $item){
            $item_email= ArrayHelper::getValue($item, 'email');
            $item_value= ArrayHelper::getValue($item, 'value');

            $item_add = [$item_email,$item_value ];

            if ($fill_gold){
                $league[self::league][self::LeagueGold][] = $item_add;
                $number_league = self::LeagueGold;

                //  заполнено зотолой лигу
                if (count($league[self::league][self::LeagueGold]) > ($countPerOne - 1)){
                    $fill_gold = false;
                }
            }
            elseif ($fill_silver){
                $league[self::league][self::LeagueSilver][] = $item_add;

                //  заполнено серебрянную лигу
                if (count($league[self::league][self::LeagueSilver]) > ($countPerOne - 1)){
                    $fill_silver = false;
                }
            }else{
                $league[self::league][self::LeagueBronze][] = $item_add;
            }
        }

        $league =  self::getFindPlaceLeague($league,$email );

        return $league;

    }

    public static function getFindPlaceLeague( $leagues = [], $email=''){

        $find_email = false;
        foreach ($leagues[self::league] as $league => $Items) {
            if ($find_email) {
                break;
            }

            $place = 1;
            foreach ($Items as $Item) {

                if (count($Item) == 2) {
                    if ($email == $Item[0]) {
                        $leagues[self::placeUserField] = $place;
                        $leagues[self::placeUserLeagueField] = $league;
                        $leagues[self::placeUserValueField] = $Item[1];
                        $find_email = true;
                        break;
                    }
                }
                $place += 1;
            }

        }

        return $leagues;
    }


    // определение количества элементов в каждой лиги
    public function getCountByLeague($data = []){
        $countPerOne = ceil( count($data) / self::countLeague);
        return $countPerOne;
    }
}