<?php

use yii\db\Migration;

/**
 * Class m220221_095528_client_video_category
 */
class m220221_095528_client_video_category extends Migration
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
        $this->createTable('{{%client_video_category}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->string()->notNull(),
            'video' => $this->text(),
            'updated_at' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);


        $this->createIndex(
            'client_video_category-client_id',
            '{{%client_video_category}}',
            'client_id'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220221_095528_client_video_category cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220221_095528_client_video_category cannot be reverted.\n";

        return false;
    }
    */
}
