<?php

use yii\db\Migration;

/**
 * Class m211215_123214_client_vote_video
 */
class m211215_123214_client_vote_video extends Migration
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


        $this->createTable('{{%client_vote_video}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer()->notNull(),
            'coins' => $this->integer()->notNull(),
            'coins_win' => $this->integer()->defaultValue(0),

            'video_left' => $this->integer()->notNull(), // левое видео
            'chanel_left' => $this->integer(),
            'count_left' => $this->integer(),

            'video_right' => $this->integer()->notNull(), // правое видео
            'chanel_right' => $this->integer(),
            'count_right' => $this->integer(),

            'video_target' => $this->integer()->notNull(), // целевое видео

            'compare' => $this->smallInteger()->defaultValue(0), // сравнение

            'type' => $this->string()->defaultValue(''), // что сравнениваем

            'status' => $this->integer()->notNull(),  // статус - выиграл/проиграл

            'created_at' => $this->integer()->notNull(),

        ], $tableOptions);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211215_123214_client_vote_video cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211215_123214_client_vote_video cannot be reverted.\n";

        return false;
    }
    */
}
