<?php

use yii\db\Migration;

/**
 * Class m210909_182352_add_column_status_client
 */
class m210909_182352_add_column_status_client extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client_disputes}}', 'status',
            $this->integer()->defaultValue(1)->after('avatar'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210909_182352_add_column_status_client cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210909_182352_add_column_status_client cannot be reverted.\n";

        return false;
    }
    */
}
