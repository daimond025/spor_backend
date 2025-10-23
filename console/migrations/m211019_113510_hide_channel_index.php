<?php

use yii\db\Migration;

/**
 * Class m211019_113510_hide_channel_index
 */
class m211019_113510_hide_channel_index extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex(
            'client_hide_channel-client_id',
            '{{%client_hide_channel}}',
            'client_id'
        );

        $this->createIndex(
            'client_hide_channel-channel_id',
            '{{%client_hide_channel}}',
            'channel_id'
        );

        $this->createIndex(
            'client_hide_channel-category_id',
            '{{%client_hide_channel}}',
            'category_id'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211019_113510_hide_channel_index cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211019_113510_hide_channel_index cannot be reverted.\n";

        return false;
    }
    */
}
