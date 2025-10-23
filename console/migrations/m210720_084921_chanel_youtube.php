<?php

use yii\db\Migration;

/**
 * Class m210720_084921_chanel_youtube
 */
class m210720_084921_chanel_youtube extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

//        $transaction = $this->getDb()->beginTransaction();
//        $transaction->commit();
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%chanel}}', [
            'id' => $this->primaryKey(),
            'channel_name' => $this->string()->notNull()->unique(),
            'channel_id' => $this->string()->notNull(),
            'subs' => $this->integer()->defaultValue(0),
            'playlist_id' => $this->string(),
            'last_video' => $this->string(),

            'source' => $this->string()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%chanel}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210720_084921_chanel_youtube cannot be reverted.\n";

        return false;
    }
    */
}
