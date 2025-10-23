<?php

use yii\db\Migration;

/**
 * Class m211214_093949_type_instant
 */
class m211214_093949_type_instant extends Migration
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


        $this->createTable('{{%type_instant}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(),
            'text' => $this->string()->notNull(),
            'status' => $this->smallInteger()->notNull()
        ], $tableOptions);

        $this->insert('{{%type_instant}}',[
            'name' => \backend\models\TypeDispute::COMMENT,
            'text' => \backend\models\TypeDispute::COMMENT,
            'status' => 1,
        ]);

        $this->insert('{{%type_instant}}',[
            'name' => \backend\models\TypeDispute::VIEW,
            'text' => \backend\models\TypeDispute::VIEW,
            'status' => 1,
        ]);

        $this->insert('{{%type_instant}}',[
            'name' => \backend\models\TypeDispute::LIKE,
            'text' => \backend\models\TypeDispute::LIKE,
            'status' => 1,
        ]);

        $this->insert('{{%type_instant}}',[
            'name' => \backend\models\TypeDispute::DISLIKE,
            'text' => \backend\models\TypeDispute::DISLIKE,
            'status' => 0,
        ]);


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211214_093949_type_instant cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211214_093949_type_instant cannot be reverted.\n";

        return false;
    }
    */
}
