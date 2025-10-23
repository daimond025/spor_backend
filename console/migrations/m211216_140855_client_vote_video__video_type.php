<?php

use yii\db\Migration;

/**
 * Class m211216_140855_client_vote_video__video_type
 */
class m211216_140855_client_vote_video__video_type extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%client_vote_video}}', 'video_left', $this->string());
        $this->alterColumn('{{%client_vote_video}}', 'chanel_left', $this->string());

        $this->alterColumn('{{%client_vote_video}}', 'video_right', $this->string());
        $this->alterColumn('{{%client_vote_video}}', 'chanel_right', $this->string());


        $this->alterColumn('{{%client_vote_video}}', 'video_target', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211216_140855_client_vote_video__video_type cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211216_140855_client_vote_video__video_type cannot be reverted.\n";

        return false;
    }
    */
}
