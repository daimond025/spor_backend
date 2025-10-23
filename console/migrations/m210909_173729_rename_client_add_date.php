<?php

use yii\db\Migration;

/**
 * Class m210909_173729_rename_client_add_date
 */
class m210909_173729_rename_client_add_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user_disputes}}', 'updated_at',
            $this->integer()->notNull()->after('avatar'));

        $this->addColumn('{{%user_disputes}}', 'created_at',
            $this->integer()->notNull()->after('updated_at'));

        $this->renameTable('{{%user_disputes}}', '{{%client_disputes}}');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210909_173729_rename_client_add_date cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210909_173729_rename_client_add_date cannot be reverted.\n";

        return false;
    }
    */
}
