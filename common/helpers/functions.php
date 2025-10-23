<?php

use backend\models\UserGoogle;


/**
 * Returns the application instance.
 * @return \yii\web\Application
 */
function app()
{
    return Yii::$app;
}
/**
 * Yii translate
 * @param string $category the message category.
 * @param string $message the message to be translated.
 * @param array $params the parameters that will be used to replace the corresponding placeholders in the message.
 * @param string $language the language code (e.g. `en-US`, `en`). If this is null, the current
 * @return string the translated message.
 */
function t($category, $message, $params = [], $language = null)
{
    return Yii::t($category, $message, $params, $language);
}

function getCode($default = 'ru')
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


function endGoogleKey(){
    \Yii::error('Вообще нет валидных ключей. Для процедуры действия создания диспутов! ',  $category= UserGoogle::CATEGORY_GENERATION);
}


