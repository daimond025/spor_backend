<?php

use yii\db\Migration;
use \backend\models\Chanel;

/**
 * Class m211104_094808_insert_type_category_channel
 */
class m211104_094808_insert_type_category_channel extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $file = __DIR__ . '/data/channels_category.csv';
        $handle = fopen($file, "r");
        $i = 0;
        while (($fileop = fgetcsv($handle, 1000, ",")) !== false)       {
            if ($i == 0){
                $i +=1;
                continue;
            }

            if (count($fileop) == 5){
                $channel_name = trim( $fileop[0]);
                $channel_id = trim( $fileop[1]);
                $category_custom  = trim( $fileop[2]);
                $top  = trim( $fileop[3]);
                $playlist_id = trim( $fileop[4]);

                $channel_ax = Chanel::find()
                    ->where(['channel_id' => $channel_id])
                    ->one();

                if ($channel_ax){
                    $channel_ax->channel_name = $channel_name;
                    $channel_ax->top = $top;
                    $channel_ax->category_custom = $category_custom;
                    $channel_ax->playlist_id = $playlist_id;
                }else{
                    $channel_ax = new Chanel();
                    $channel_ax->channel_name = $channel_name;
                    $channel_ax->channel_id = $channel_id;
                    $channel_ax->source = 'youtube';
                    $channel_ax->video = 0;
                    $channel_ax->view = 0;
                    $channel_ax->last_video = ' ';
                    $channel_ax->playlist_id = $playlist_id;

                    $channel_ax->top = $top;
                    $channel_ax->category_custom = $category_custom;
                }
                $channel_ax->save();
            }
        }


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211104_094808_insert_type_category_channel cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211104_094808_insert_type_category_channel cannot be reverted.\n";

        return false;
    }
    */
}
