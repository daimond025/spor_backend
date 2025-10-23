<?php

use yii\db\Migration;

/**
 * Class m211006_123820_add_column_client_hide_channel
 */
class m211006_123820_add_column_client_hide_channel extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client_hide_channel}}', 'updated_at',
            $this->integer()->defaultValue(0)->after('count')
        );

        $this->addColumn('{{%client_hide_channel}}', 'created_at',
            $this->integer()->defaultValue(0)->after('updated_at')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211006_123820_add_column_client_hide_channel cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211006_123820_add_column_client_hide_channel cannot be reverted.\n";

        return false;
    }
    */
}
