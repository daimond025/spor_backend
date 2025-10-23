<?php

use yii\db\Migration;

/**
 * Class m210930_135028_table_hide_channel_for_client
 */
class m210930_135028_table_hide_channel_for_client extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%client_hide_channel}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer(),
            'channel_id' => $this->integer(),
            'category_id' => $this->integer()
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210930_135028_table_hide_channel_for_client cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210930_135028_table_hide_channel_for_client cannot be reverted.\n";

        return false;
    }
    */
}
