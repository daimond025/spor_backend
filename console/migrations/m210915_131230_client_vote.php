<?php

use yii\db\Migration;

/**
 * Class m210915_131230_client_vote
 */
class m210915_131230_client_vote extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%client_vote_dispute}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer()->notNull(),
            'coins' => $this->integer()->notNull(),
            'dispute_id' => $this->integer()->notNull(),
            'channel_id' => $this->string()->defaultValue(''),
            'video' => $this->string()->notNull(),
            'type' => $this->string()->defaultValue(''),
            'compare' => $this->smallInteger()->defaultValue(0),
            'type_id' => $this->integer()->notNull(),
            'count_now' => $this->integer(),  // в данный момент
            'count_goal' => $this->integer()->notNull(),  // целевое
            'count_init' => $this->integer()->notNull(),  // первоначальное
            'status' => $this->integer()->notNull()->defaultValue(1),  // статус - активен ли сейчас / или закончен
            'time_end' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210915_131230_client_vote cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210915_131230_client_vote cannot be reverted.\n";

        return false;
    }
    */
}
