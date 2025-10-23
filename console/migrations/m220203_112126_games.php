<?php

use yii\db\Migration;

/**
 * Class m220203_112126_games
 */
class m220203_112126_games extends Migration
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


        $this->createTable('{{%client_competitions}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer()->notNull(),
            'coins' => $this->integer()->notNull(),
            'type' => $this->integer(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            'client_id-client_competitions-client_id',
            '{{%client_competitions}}',
            'client_id'
        );



    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220203_112126_games cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220203_112126_games cannot be reverted.\n";

        return false;
    }
    */
}
