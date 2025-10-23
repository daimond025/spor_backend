<?php

use yii\db\Migration;

/**
 * Class m220322_082559_ios_push_table
 */
class m220322_082559_ios_push_table extends Migration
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
        $this->createTable('{{%ios_push}}', [
            'id' => $this->primaryKey(),
            'device' =>  $this->string()->defaultValue(''),
            'ios' =>  $this->string()->defaultValue(''),
            'token' => $this->string()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);


        $this->createIndex(
            'ios_push-token',
            '{{%ios_push}}',
            'token'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220322_082559_ios_push_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220322_082559_ios_push_table cannot be reverted.\n";

        return false;
    }
    */
}
