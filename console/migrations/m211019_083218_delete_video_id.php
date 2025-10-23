<?php

use yii\db\Migration;

/**
 * Class m211019_083218_delete_video_id
 */
class m211019_083218_delete_video_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropIndex('client_interest_dispute-video_id', '{{%client_interest_dispute}}');
        $this->dropColumn('{{%client_interest_dispute}}', 'video_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211019_083218_delete_video_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211019_083218_delete_video_id cannot be reverted.\n";

        return false;
    }
    */
}
