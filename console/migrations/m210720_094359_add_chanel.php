<?php

use yii\db\Migration;
use \backend\models\Chanel;

/**
 * Class m210720_094359_add_chanel
 */
class m210720_094359_add_chanel extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $file = '/opt/youtube.csv';
        $handle = fopen($file, "r");
        $i = 0;
        while (($fileop = fgetcsv($handle, 1000, ",")) !== false)       {
            if ($i == 0){
                $i +=1;
                continue;
            }
            $chanel =  new Chanel() ;
            $chanel->channel_name = $fileop[0];
            $chanel->channel_id = $fileop[1];
            $chanel->subs = $fileop[2];
            $chanel->playlist_id = $fileop[3];
            $chanel->last_video = $fileop[4];
            $chanel->source = 'youtube';
            $chanel->save();
        }

    }


    /**
     * {@inheritdoc}
     */
    public function down()
    {
        Yii::$app->db->createCommand()->truncateTable('{{%chanel}}')->execute();
    }
}
