<?php

use yii\db\Migration;

/**
 * Class m210809_110933_settings_status_params
 */
class m210809_110933_settings_status_params extends Migration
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

        //
        $this->createTable('{{%setting}}', [
            'id' => $this->primaryKey(),
            // типы
            'name' => $this->integer()->notNull(),
            'value' => $this->integer()->notNull(),
            // время создания и обновления
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        // СТАТУСЫ
        $this->insert('{{%status}}',[
            'status_id' => \backend\models\Status::STATUS_CREATE ,
            'status_name' => 'Create',
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        $this->insert('{{%status}}',[
            'status_id' => \backend\models\Status::STATUS_ACTIVE ,
            'status_name' => 'Active',
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        $this->insert('{{%status}}',[
            'status_id' => \backend\models\Status::STATUS_VOTE_END ,
            'status_name' => 'Vote End',
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        $this->insert('{{%status}}',[
            'status_id' => \backend\models\Status::STATUS_VOTE_ANALIS ,
            'status_name' => 'Vote Analis',
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        $this->insert('{{%status}}',[
            'status_id' => \backend\models\Status::STATUS_CLOSED ,
            'status_name' => 'Close',
            'created_at' => time(),
            'updated_at' => time(),
        ]);


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210809_110933_settings_status_params cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210809_110933_settings_status_params cannot be reverted.\n";

        return false;
    }
    */
}
