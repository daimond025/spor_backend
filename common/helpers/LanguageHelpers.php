<?php
namespace common\helpers;
use Yii;

class LanguageHelpers
{
    /**
     * @param string $default
     * @return mixed|string
     */
    public static function getCode($default = 'de')
    {
        $language = Yii::$app->language;

        if (isset($language->value)) {
            $lang_array = explode('-', $language->value);
            return $lang_array[0];
        } elseif (is_string($language)) {
            $lang_array = explode('-', $language);
            return $lang_array[0];
        }

        return $default;
    }
}