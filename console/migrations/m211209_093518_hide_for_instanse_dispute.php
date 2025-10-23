<?php

use yii\db\Migration;

/**
 * Class m211209_093518_hide_for_instanse_dispute
 */
class m211209_093518_hide_for_instanse_dispute extends Migration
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
        $this->createTable('{{%client_instant_video}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->string()->notNull(),
            'video' => $this->text(),
            'updated_at' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);


        $this->createIndex(
            'client_instant_video-client_id',
            '{{%client_instant_video}}',
            'client_id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211209_093518_hide_for_instanse_dispute cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211209_093518_hide_for_instanse_dispute cannot be reverted.\n";

        return false;
    }
    */
}
