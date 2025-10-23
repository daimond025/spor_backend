<?php

use yii\db\Migration;

/**
 * Class m210914_141440_client_hide_disputes
 */
class m210914_141440_client_hide_disputes extends Migration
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

        $this->createTable('{{%client_hide_dispute}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer()->notNull(),
            'client_email' => $this->string()->defaultValue(''),
            'dispute_id' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex(
            'client_id-client_hide_dispute',
            '{{%client_hide_dispute}}',
            'client_id'
        );

        $this->createIndex(
            'dispute_id-client_hide_dispute',
            '{{%client_hide_dispute}}',
            'dispute_id'
        );


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210914_141440_client_hide_disputes cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210914_141440_client_hide_disputes cannot be reverted.\n";

        return false;
    }
    */
}
