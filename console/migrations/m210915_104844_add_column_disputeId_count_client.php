<?php

use yii\db\Migration;

/**
 * Class m210915_104844_add_column_disputeId_count_client
 */
class m210915_104844_add_column_disputeId_count_client extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%dispute}}', 'dispute_id',
            $this->integer()->notNull()->after('id'));

        $this->addColumn('{{%client_disputes}}', 'coins',
            $this->integer()->notNull()->after('id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210915_104844_add_column_disputeId_count_client cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210915_104844_add_column_disputeId_count_client cannot be reverted.\n";

        return false;
    }
    */
}
