<?php

use yii\db\Migration;

/**
 * Class m210721_120242_video_config
 */
class m210721_120242_video_config extends Migration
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

//        таблица пользователей для запросов
        $this->createTable('{{%user_google}}', [
            'id' => $this->primaryKey(),
            'user' => $this->string(),
            'key' => $this->string()->notNull(),
            'status' => $this->smallInteger()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createTable('{{%video}}', [
            'id' => $this->primaryKey(),
            'chanel' => $this->string(),
            'video' => $this->string(),
            'title' => $this->string(),
            'count' => $this->string()->notNull(),
            'view' => $this->integer()->defaultValue(0),
            'like' => $this->integer()->defaultValue(0),
            'dislike' => $this->integer()->defaultValue(0),

            'image_default' => $this->string(),
            'image_medium' => $this->string(),
            'image_high' => $this->string(),
            'image_standard' => $this->string(),
            'image_maxres' => $this->string(),

            'description' => $this->string(),
            'publish_at' => $this->integer()->notNull(),

            'source' => $this->string(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

//        $this->addForeignKey(
//            'videoIds',
//            '{{%video}}', // это название текущей таблицы
//            'video', // это имя поля в текущей таблице, которое будет ключом
//            '{{%chanel}}', // это имя таблицы, с которой хотим связаться
//            'last_video', // это поле таблицы, с которым хотим связаться
//            'CASCADE'
//        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user_google}}');
        $this->dropTable('{{%video}}');
//        $this->dropForeignKey(
//            'videoIds',
//            '{{%video}}'
//        );
    }


}
