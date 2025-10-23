<?php

use yii\db\Migration;

/**
 * Class m220307_092651_android_push_token
 */
class m220307_092651_android_push_token extends Migration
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
        $this->createTable('{{%android_push}}', [
            'id' => $this->primaryKey(),
            'token' => $this->string()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);


        $this->createIndex(
            'android_push-token',
            '{{%android_push}}',
            'token'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220307_092651_android_push_token cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220307_092651_android_push_token cannot be reverted.\n";

        return false;
    }
    */
}
